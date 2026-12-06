<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SalePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SalePaymentController extends Controller
{
    public function store(Request $request, int $sale)
    {
        abort_unless(
            $request->user()->hasAnyRole([
                'administrator',
                'pegawai',
            ]),
            403
        );

        Gate::authorize('view transactions');
        Gate::authorize('manage transactions');

        $validated = $request->validate([
            'amount' => [
                'bail',
                'required',
                'numeric',
                'regex:/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/',
                'min:0.01',
            ],
            'confirmed' => [
                'required',
                'accepted',
            ],
        ]);

        $amount = $this->normalizeAmount(
            (string) $validated['amount']
        );

        $actor = $request->user();

        $payment = DB::transaction(function () use (
            $sale,
            $amount,
            $actor
        ) {
            $target = Sale::whereKey($sale)
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->order()->exists()) {
                throw ValidationException::withMessages([
                    'payment' =>
                        'Penjualan ini berasal dari pemesanan Customer.',
                ]);
            }

            if ($target->directPayment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' =>
                        'Pembayaran penjualan sudah tercatat.',
                ]);
            }

            if ($amount !== (string) $target->total_amount) {
                throw ValidationException::withMessages([
                    'amount' =>
                        'Nominal pembayaran harus sama dengan total penjualan.',
                ]);
            }

            $payment = new SalePayment();

            $payment->sale_id = $target->id;
            $payment->payment_method = 'cash';
            $payment->amount = $amount;
            $payment->received_by = $actor->id;
            $payment->receiver_name = $actor->name;
            $payment->paid_at = now();

            $payment->save();

            return $payment;
        }, 3);

        Log::info('Pembayaran penjualan langsung berhasil dicatat.', [
            'actor_id' => $actor->id,
            'sale_id' => $payment->sale_id,
            'sale_payment_id' => $payment->id,
            'amount' => $payment->amount,
            'payment_method' => $payment->payment_method,
        ]);

        return redirect()
            ->route('sales.show', $payment->sale_id)
            ->with('success', 'Pembayaran tunai berhasil dicatat.');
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
