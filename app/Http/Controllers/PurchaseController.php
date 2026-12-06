<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    private const MAX_STOCK = 2147483647;

    private const MAX_AMOUNT_MINOR = 999999999999999999;

    public function index(Request $request)
    {
        Gate::authorize('view transactions');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $search = $validated['search'] ?? '';
        $date = $validated['date'] ?? '';

        $purchases = Purchase::query()
            ->withCount('details')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where(
                        'purchase_number',
                        'like',
                        '%' . $search . '%'
                    )
                        ->orWhere(
                            'supplier_name',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'operator_name',
                            'like',
                            '%' . $search . '%'
                        );
                });
            })
            ->when($date !== '', function ($query) use ($date) {
                $query->whereDate('purchase_date', $date);
            })
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($validated);

        return view('purchases.index', compact(
            'purchases',
            'search',
            'date'
        ));
    }

    public function create()
    {
        Gate::authorize('manage transactions');

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'sku',
                'name',
                'purchase_price',
                'stock',
            ]);

        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage transactions');

        $validated = $request->validate([
            'supplier_name' => [
                'required',
                'string',
                'max:150',
            ],
            'purchase_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . now('Asia/Jakarta')->toDateString(),
            ],
            'items' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],
            'items.*' => [
                'required',
                'array:product_id,quantity,purchase_price',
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
            'items.*.purchase_price' => [
                'bail',
                'required',
                'numeric',
                'regex:/\A[0-9]{1,13}(?:\.[0-9]{1,2})?\z/',
                'min:0.01',
            ],
        ]);

        $actorId = $request->user()->id;
        $operatorName = $request->user()->name;

        $purchase = DB::transaction(function () use (
            $validated,
            $actorId,
            $operatorName
        ) {
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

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
                            'Barang tidak tersedia atau sudah nonaktif.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity > self::MAX_STOCK - $product->stock) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            'Jumlah pembelian melebihi batas kapasitas stok.',
                    ]);
                }

                $priceMinor = $this->toMinorUnits(
                    (string) $item['purchase_price']
                );

                if (
                    $priceMinor >
                    intdiv(self::MAX_AMOUNT_MINOR, $quantity)
                ) {
                    throw ValidationException::withMessages([
                        "items.{$index}.purchase_price" =>
                            'Subtotal pembelian melebihi batas nominal.',
                    ]);
                }

                $subtotalMinor = $priceMinor * $quantity;

                if (
                    $subtotalMinor >
                    self::MAX_AMOUNT_MINOR - $totalMinor
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Total pembelian melebihi batas nominal.',
                    ]);
                }

                $totalMinor += $subtotalMinor;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'purchase_price' => $this->fromMinorUnits(
                        $priceMinor
                    ),
                    'subtotal' => $this->fromMinorUnits(
                        $subtotalMinor
                    ),
                ];
            }

            $purchase = new Purchase([
                'supplier_name' => $validated['supplier_name'],
                'purchase_date' => $validated['purchase_date'],
            ]);

            $purchase->user_id = $actorId;
            $purchase->operator_name = $operatorName;

            $purchase->purchase_number =
                'PUR-' .
                now('Asia/Jakarta')->format('Ymd') .
                '-' .
                Str::ulid();

            $purchase->total_amount = $this->fromMinorUnits(
                $totalMinor
            );

            $purchase->save();

            foreach ($preparedItems as $item) {
                $product = $item['product'];

                $detail = new PurchaseDetail([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $item['purchase_price'],
                ]);

                $detail->product_sku = $product->sku;
                $detail->product_name = $product->name;
                $detail->subtotal = $item['subtotal'];

                $purchase->details()->save($detail);

                $product->stock += $item['quantity'];
                $product->save();
            }

            return $purchase;
        }, 3);

        Log::info('Transaksi pembelian berhasil dibuat.', [
            'actor_id' => $actorId,
            'purchase_id' => $purchase->id,
            'purchase_number' => $purchase->purchase_number,
            'total_amount' => $purchase->total_amount,
            'item_count' => count($validated['items']),
        ]);

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Transaksi pembelian berhasil disimpan.');
    }

    public function show(Purchase $purchase)
    {
        Gate::authorize('view transactions');

        $purchase->load('details');

        return view('purchases.show', compact('purchase'));
    }

    private function toMinorUnits(string $amount): int
    {
        $parts = explode('.', $amount, 2);

        $whole = (int) $parts[0];

        $fraction = (int) str_pad(
            $parts[1] ?? '',
            2,
            '0',
            STR_PAD_RIGHT
        );

        return ($whole * 100) + $fraction;
    }

    private function fromMinorUnits(int $amount): string
    {
        return intdiv($amount, 100)
            . '.'
            . str_pad(
                (string) ($amount % 100),
                2,
                '0',
                STR_PAD_LEFT
            );
    }
}
