<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const MAX_AMOUNT_MINOR = 999999999999999999;

    public function index(Request $request)
    {
        $this->authorizeCustomer($request);

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('payment')
            ->withCount('details')
            ->orderByDesc('id')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $this->authorizeCustomer($request);

        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $products = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get([
                'id',
                'sku',
                'name',
                'selling_price',
                'stock',
            ]);

        $selectedProductId = $validated['product_id'] ?? null;
        $requestToken = (string) Str::uuid();

        return view('orders.create', compact(
            'products',
            'selectedProductId',
            'requestToken'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeCustomer($request);

        $validated = $request->validate([
            'request_token' => ['required', 'uuid'],
            'items' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'items.*' => [
                'required',
                'array:product_id,quantity',
            ],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],
        ]);

        $actorId = $request->user()->id;
        $token = strtolower($validated['request_token']);

        try {
            [$order, $created] = DB::transaction(function () use (
                $validated,
                $actorId,
                $token
            ) {
                $customer = User::whereKey($actorId)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $customer->hasRole('customer') &&
                    $customer->can('view orders'),
                    403
                );

                $existing = Order::where('request_token', $token)
                    ->first();

                if ($existing) {
                    $this->validateReplay(
                        $existing,
                        $actorId,
                        $validated['items']
                    );

                    return [$existing, false];
                }

                $productIds = collect($validated['items'])
                    ->pluck('product_id')
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values()
                    ->all();

                if (
                    count($productIds) !==
                    count(array_unique($productIds))
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang yang sama tidak boleh dipilih dua kali.',
                    ]);
                }

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalMinor = 0;
                $preparedItems = [];

                foreach ($validated['items'] as $index => $item) {
                    $product = $products->get(
                        (int) $item['product_id']
                    );

                    if (!$product || !$product->is_active) {
                        throw ValidationException::withMessages([
                            "items.{$index}.product_id" =>
                                'Barang tidak tersedia.',
                        ]);
                    }

                    $quantity = (int) $item['quantity'];

                    if ($quantity > $product->stock) {
                        throw ValidationException::withMessages([
                            "items.{$index}.quantity" =>
                                'Stok ' . $product->name .
                                ' tidak mencukupi.',
                        ]);
                    }

                    $priceMinor = $this->toMinorUnits(
                        (string) $product->selling_price
                    );

                    if (
                        $priceMinor >
                        intdiv(self::MAX_AMOUNT_MINOR, $quantity)
                    ) {
                        throw ValidationException::withMessages([
                            "items.{$index}.quantity" =>
                                'Subtotal pemesanan melebihi batas nominal.',
                        ]);
                    }

                    $subtotalMinor = $priceMinor * $quantity;

                    if (
                        $subtotalMinor >
                        self::MAX_AMOUNT_MINOR - $totalMinor
                    ) {
                        throw ValidationException::withMessages([
                            'items' =>
                                'Total pemesanan melebihi batas nominal.',
                        ]);
                    }

                    $totalMinor += $subtotalMinor;

                    $preparedItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $this->fromMinorUnits(
                            $subtotalMinor
                        ),
                    ];
                }

                if ($totalMinor <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Total pemesanan harus lebih dari nol.',
                    ]);
                }

                $order = new Order();

                $order->user_id = $customer->id;
                $order->customer_name = $customer->name;
                $order->request_token = $token;

                $order->order_number =
                    'ORD-' .
                    now('Asia/Jakarta')->format('Ymd') .
                    '-' .
                    Str::ulid();

                $order->order_date = now('Asia/Jakarta')
                    ->toDateString();

                $order->status = Order::STATUS_PENDING;

                $order->total_amount = $this->fromMinorUnits(
                    $totalMinor
                );

                $order->save();

                foreach ($preparedItems as $item) {
                    $product = $item['product'];

                    $detail = new OrderDetail([
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                    ]);

                    $detail->product_sku = $product->sku;
                    $detail->product_name = $product->name;
                    $detail->selling_price = $product->selling_price;
                    $detail->subtotal = $item['subtotal'];

                    $order->details()->save($detail);
                }

                return [$order, true];
            }, 3);
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            $order = Order::where('request_token', $token)->first();

            if (!$order) {
                throw $exception;
            }

            $this->validateReplay(
                $order,
                $actorId,
                $validated['items']
            );

            $created = false;
        }

        if ($created) {
            Log::info('Pemesanan berhasil dibuat.', [
                'actor_id' => $actorId,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => $order->total_amount,
                'item_count' => count($validated['items']),
            ]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with(
                'success',
                $created
                    ? 'Pemesanan berhasil dibuat.'
                    : 'Pemesanan tersebut sudah tercatat.'
            );
    }

    public function show(Request $request, int $order)
    {
        $this->authorizeCustomer($request);

        $order = Order::query()
            ->where('user_id', $request->user()->id)
            ->with(['details', 'payment'])
            ->findOrFail($order);

        $isStaff = false;

        return view('orders.show', compact(
            'order',
            'isStaff'
        ));
    }

    public function staffIndex(Request $request)
    {
        $this->authorizeStaff($request);

        Gate::authorize('view orders');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    Order::STATUS_PENDING,
                    Order::STATUS_PROCESSING,
                    Order::STATUS_COMPLETED,
                    Order::STATUS_CANCELLED,
                ]),
            ],
        ]);

        $search = $validated['search'] ?? '';
        $status = $validated['status'] ?? '';

        $orders = Order::query()
            ->with('payment')
            ->withCount('details')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where(
                        'order_number',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'customer_name',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($validated);

        return view('orders.staff-index', compact(
            'orders',
            'search',
            'status'
        ));
    }

    public function staffShow(Request $request, int $order)
    {
        $this->authorizeStaff($request);

        Gate::authorize('view orders');

        $order = Order::with(['details', 'payment'])
            ->findOrFail($order);

        $isStaff = true;

        return view('orders.show', compact(
            'order',
            'isStaff'
        ));
    }

    public function cancel(Request $request, int $order)
    {
        $actor = $request->user();
        $isCustomer = $actor->hasRole('customer');

        if ($isCustomer) {
            $this->authorizeCustomer($request);
        } else {
            $this->authorizeStaff($request);
            Gate::authorize('manage orders');
        }

        $target = DB::transaction(function () use (
            $order,
            $actor,
            $isCustomer
        ) {
            $query = Order::whereKey($order);

            if ($isCustomer) {
                $query->where('user_id', $actor->id);
            }

            $target = $query->lockForUpdate()->firstOrFail();

            $payment = $target->payment()
                ->lockForUpdate()
                ->first();

            if (
                $target->status !== Order::STATUS_PENDING ||
                ($payment &&
                    $payment->status !== Payment::STATUS_REJECTED)
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak dapat dibatalkan pada status saat ini.',
                ]);
            }

            $target->status = Order::STATUS_CANCELLED;
            $target->save();

            return $target;
        }, 3);

        Log::info('Pemesanan berhasil dibatalkan.', [
            'actor_id' => $actor->id,
            'order_id' => $target->id,
        ]);

        return redirect()
            ->route(
                $isCustomer ? 'orders.show' : 'staff.orders.show',
                $target
            )
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function complete(Request $request, int $order)
    {
        $this->authorizeStaff($request);

        Gate::authorize('manage orders');
        Gate::authorize('manage transactions');

        $actorId = $request->user()->id;
        $operatorName = $request->user()->name;

        $target = DB::transaction(function () use (
            $order,
            $actorId,
            $operatorName
        ) {
            $target = Order::whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $target->status !== Order::STATUS_PROCESSING ||
                $target->sale_id !== null
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak dapat diselesaikan pada status saat ini.',
                ]);
            }

            $payment = $target->payment()
                ->lockForUpdate()
                ->first();

            if (
                !$payment ||
                $payment->status !== Payment::STATUS_VERIFIED ||
                (string) $payment->amount !==
                    (string) $target->total_amount
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Pembayaran belum terverifikasi atau nominal tidak sesuai.',
                ]);
            }

            $details = $target->details()
                ->orderBy('product_id')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'Detail pesanan tidak tersedia.',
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
                        'order' => 'Stok atau status barang ' .
                            $detail->product_name .
                            ' tidak memenuhi syarat penyelesaian.',
                    ]);
                }
            }

            $sale = new Sale([
                'customer_name' => $target->customer_name,
                'sale_date' => now('Asia/Jakarta')->toDateString(),
            ]);

            $sale->user_id = $actorId;
            $sale->operator_name = $operatorName;

            $sale->sale_number =
                'SAL-' .
                now('Asia/Jakarta')->format('Ymd') .
                '-' .
                Str::ulid();

            $sale->total_amount = $target->total_amount;
            $sale->save();

            foreach ($details as $detail) {
                $product = $products->get($detail->product_id);

                $saleDetail = new SaleDetail([
                    'product_id' => $product->id,
                    'quantity' => $detail->quantity,
                ]);

                $saleDetail->product_sku = $detail->product_sku;
                $saleDetail->product_name = $detail->product_name;
                $saleDetail->purchase_price = $product->purchase_price;
                $saleDetail->selling_price = $detail->selling_price;
                $saleDetail->subtotal = $detail->subtotal;

                $sale->details()->save($saleDetail);

                $product->stock -= $detail->quantity;
                $product->save();
            }

            $target->sale_id = $sale->id;
            $target->status = Order::STATUS_COMPLETED;
            $target->save();

            return $target;
        }, 3);

        Log::info('Pemesanan berhasil diselesaikan.', [
            'actor_id' => $actorId,
            'order_id' => $target->id,
            'sale_id' => $target->sale_id,
            'total_amount' => $target->total_amount,
        ]);

        return redirect()
            ->route('staff.orders.show', $target)
            ->with('success', 'Pesanan berhasil diselesaikan dan penjualan telah dicatat.');
    }

    private function authorizeCustomer(Request $request): void
    {
        abort_unless(
            $request->user()->hasRole('customer'),
            403
        );

        Gate::authorize('view orders');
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
    }

    private function validateReplay(
        Order $order,
        int $actorId,
        array $items
    ): void {
        if ((int) $order->user_id !== $actorId) {
            throw ValidationException::withMessages([
                'request_token' => 'Token pemesanan tidak valid.',
            ]);
        }

        $saved = $order->details()
            ->orderBy('product_id')
            ->get(['product_id', 'quantity'])
            ->map(fn ($detail) => [
                (int) $detail->product_id,
                (int) $detail->quantity,
            ])->all();

        $submitted = collect($items)
            ->map(fn ($item) => [
                (int) $item['product_id'],
                (int) $item['quantity'],
            ])
            ->sortBy(fn ($item) => $item[0])
            ->values()
            ->all();

        if ($saved !== $submitted) {
            throw ValidationException::withMessages([
                'request_token' =>
                    'Token sudah digunakan untuk pemesanan yang berbeda.',
            ]);
        }
    }

    private function toMinorUnits(string $amount): int
    {
        $parts = explode('.', $amount, 2);

        return ((int) $parts[0] * 100) +
            (int) str_pad(
                $parts[1] ?? '',
                2,
                '0',
                STR_PAD_RIGHT
            );
    }

    private function fromMinorUnits(int $amount): string
    {
        return intdiv($amount, 100) .
            '.' .
            str_pad(
                (string) ($amount % 100),
                2,
                '0',
                STR_PAD_LEFT
            );
    }
}
