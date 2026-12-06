<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, int $order)
    {
        abort_unless(
            $request->user()->hasRole('customer'),
            403
        );

        Gate::authorize('view orders');

        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:bank_transfer',
            ],
            'payment_reference' => [
                'required',
                'string',
                'min:5',
                'max:100',
                'regex:/\A[A-Za-z0-9_-]+\z/',
            ],
            'amount' => [
                'bail',
                'required',
                'numeric',
                'regex:/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/',
                'min:0.01',
            ],
        ]);

        $actorId = $request->user()->id;

        $reference = strtoupper(
            trim($validated['payment_reference'])
        );

        $amount = $this->normalizeAmount(
            (string) $validated['amount']
        );

        try {
            [$payment, $resubmitted] = DB::transaction(
                function () use (
                    $order,
                    $actorId,
                    $validated,
                    $reference,
                    $amount
                ) {
                    $target = Order::query()
                        ->whereKey($order)
                        ->where('user_id', $actorId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($target->status !== Order::STATUS_PENDING) {
                        throw ValidationException::withMessages([
                            'payment' =>
                                'Pesanan tidak menerima pembayaran pada status saat ini.',
                        ]);
                    }

                    if ($amount !== (string) $target->total_amount) {
                        throw ValidationException::withMessages([
                            'amount' =>
                                'Nominal pembayaran harus sesuai dengan total pemesanan.',
                        ]);
                    }

                    $payment = $target->payment()
                        ->lockForUpdate()
                        ->first();

                    if (
                        $payment &&
                        $payment->status !== Payment::STATUS_REJECTED
                    ) {
                        throw ValidationException::withMessages([
                            'payment' =>
                                'Konfirmasi pembayaran sudah tersedia.',
                        ]);
                    }

                    $duplicate = Payment::query()
                        ->where('payment_method', $validated['payment_method'])
                        ->where('payment_reference', $reference)
                        ->where('order_id', '<>', $target->id)
                        ->exists();

                    if ($duplicate) {
                        throw ValidationException::withMessages([
                            'payment_reference' =>
                                'Referensi pembayaran tidak dapat digunakan.',
                        ]);
                    }

                    $resubmitted = $payment !== null;

                    $payment = $payment ?? new Payment();

                    $payment->order_id = $target->id;

                    $payment->payment_method =
                        $validated['payment_method'];

                    $payment->payment_reference = $reference;
                    $payment->amount = $amount;
                    $payment->status = Payment::STATUS_PENDING;

                    $payment->verified_by = null;
                    $payment->verifier_name = null;
                    $payment->verified_at = null;
                    $payment->rejection_reason = null;
                    $payment->submitted_at = now();

                    $payment->save();

                    return [$payment, $resubmitted];
                },
                3
            );
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw ValidationException::withMessages([
                    'payment_reference' =>
                        'Referensi atau konfirmasi pembayaran sudah digunakan.',
                ]);
            }

            throw $exception;
        }

        Log::info(
            $resubmitted
                ? 'Konfirmasi pembayaran dikirim ulang.'
                : 'Konfirmasi pembayaran berhasil dibuat.',
            [
                'actor_id' => $actorId,
                'order_id' => $payment->order_id,
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
            ]
        );

        return redirect()
            ->route('orders.show', $payment->order_id)
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim.');
    }

    public function verify(Request $request, int $order)
    {
        $this->authorizeStaff($request);

        $actor = $request->user();

        $payment = DB::transaction(function () use (
            $order,
            $actor
        ) {
            $target = Order::whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = $target->payment()
                ->lockForUpdate()
                ->first();

            if (
                $target->status !== Order::STATUS_PENDING ||
                !$payment ||
                $payment->status !== Payment::STATUS_PENDING
            ) {
                throw ValidationException::withMessages([
                    'payment' =>
                        'Pembayaran tidak dapat diverifikasi pada status saat ini.',
                ]);
            }

            if (
                (string) $payment->amount !==
                (string) $target->total_amount
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Nominal pembayaran tidak sesuai.',
                ]);
            }

            $details = $target->details()
                ->orderBy('product_id')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'payment' => 'Detail pemesanan tidak tersedia.',
                ]);
            }

            $products = Product::query()
                ->whereIn('id', $details->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($details as $detail) {
                $product = $products->get($detail->product_id);

                if (
                    !$product ||
                    !$product->is_active ||
                    $detail->quantity < 1 ||
                    $detail->quantity > $product->stock
                ) {
                    throw ValidationException::withMessages([
                        'payment' => 'Stok atau status barang ' .
                            $detail->product_name .
                            ' tidak memenuhi syarat.',
                    ]);
                }
            }

            $payment->status = Payment::STATUS_VERIFIED;
            $payment->verified_by = $actor->id;
            $payment->verifier_name = $actor->name;
            $payment->verified_at = now();
            $payment->rejection_reason = null;
            $payment->save();

            $target->status = Order::STATUS_PROCESSING;
            $target->save();

            return $payment;
        }, 3);

        Log::info('Pembayaran berhasil diverifikasi.', [
            'actor_id' => $actor->id,
            'order_id' => $payment->order_id,
            'payment_id' => $payment->id,
            'amount' => $payment->amount,
        ]);

        return redirect()
            ->route('staff.orders.show', $payment->order_id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, int $order)
    {
        $this->authorizeStaff($request);

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        $actor = $request->user();

        $payment = DB::transaction(function () use (
            $order,
            $actor,
            $validated
        ) {
            $target = Order::whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = $target->payment()
                ->lockForUpdate()
                ->first();

            if (
                $target->status !== Order::STATUS_PENDING ||
                !$payment ||
                $payment->status !== Payment::STATUS_PENDING
            ) {
                throw ValidationException::withMessages([
                    'payment' =>
                        'Pembayaran tidak dapat ditolak pada status saat ini.',
                ]);
            }

            $payment->status = Payment::STATUS_REJECTED;
            $payment->verified_by = $actor->id;
            $payment->verifier_name = $actor->name;
            $payment->verified_at = null;

            $payment->rejection_reason =
                $validated['rejection_reason'];

            $payment->save();

            return $payment;
        }, 3);

        Log::info('Pembayaran ditolak.', [
            'actor_id' => $actor->id,
            'order_id' => $payment->order_id,
            'payment_id' => $payment->id,
        ]);

        return redirect()
            ->route('staff.orders.show', $payment->order_id)
            ->with('success', 'Konfirmasi pembayaran telah ditolak.');
    }

    private function authorizeStaff(Request $request): void
    {
        abort_unless(
            $request->user()->hasAnyRole([
                'administrator',
                'pegawai',
            ]),
            403
        );

        Gate::authorize('manage orders');
        Gate::authorize('manage transactions');
    }

    private function normalizeAmount(string $amount): string
    {
        $parts = explode('.', $amount, 2);

        $whole = ltrim($parts[0], '0');

        return ($whole === '' ? '0' : $whole) .
            '.' .
            str_pad(
                $parts[1] ?? '',
                2,
                '0',
                STR_PAD_RIGHT
            );
    }
}
