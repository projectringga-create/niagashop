<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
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

        $sales = Sale::query()
            ->withCount('details')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where(
                        'sale_number',
                        'like',
                        '%' . $search . '%'
                    )
                        ->orWhere(
                            'customer_name',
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
                $query->whereDate('sale_date', $date);
            })
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($validated);

        return view('sales.index', compact(
            'sales',
            'search',
            'date'
        ));
    }

    public function create()
    {
        Gate::authorize('manage transactions');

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

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage transactions');

        $validated = $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:150',
            ],
            'sale_date' => [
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
        $operatorName = $request->user()->name;

        $sale = DB::transaction(function () use (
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

            if (
                count($productIds) !==
                count(array_unique($productIds))
            ) {
                throw ValidationException::withMessages([
                    'items' => 'Barang yang sama tidak boleh dimasukkan lebih dari satu kali.',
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
                            'Barang tidak tersedia atau sudah nonaktif.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            'Stok ' . $product->name .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $product->stock . ' unit.',
                    ]);
                }

                $sellingPrice = (string) $product->selling_price;
                $purchasePrice = (string) $product->purchase_price;

                $priceMinor = $this->toMinorUnits(
                    $sellingPrice
                );

                if (
                    $priceMinor >
                    intdiv(self::MAX_AMOUNT_MINOR, $quantity)
                ) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            'Subtotal penjualan melebihi batas nominal.',
                    ]);
                }

                $subtotalMinor = $priceMinor * $quantity;

                if (
                    $subtotalMinor >
                    self::MAX_AMOUNT_MINOR - $totalMinor
                ) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Total penjualan melebihi batas nominal.',
                    ]);
                }

                $totalMinor += $subtotalMinor;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                    'subtotal' => $this->fromMinorUnits(
                        $subtotalMinor
                    ),
                ];
            }

            $sale = new Sale([
                'customer_name' => $validated['customer_name'],
                'sale_date' => $validated['sale_date'],
            ]);

            $sale->user_id = $actorId;
            $sale->operator_name = $operatorName;

            $sale->sale_number =
                'SAL-' .
                now('Asia/Jakarta')->format('Ymd') .
                '-' .
                Str::ulid();

            $sale->total_amount = $this->fromMinorUnits(
                $totalMinor
            );

            $sale->save();

            foreach ($preparedItems as $item) {
                $product = $item['product'];

                $detail = new SaleDetail([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                ]);

                $detail->product_sku = $product->sku;
                $detail->product_name = $product->name;

                $detail->purchase_price =
                    $item['purchase_price'];

                $detail->selling_price =
                    $item['selling_price'];

                $detail->subtotal =
                    $item['subtotal'];

                $sale->details()->save($detail);

                $product->stock -= $item['quantity'];
                $product->save();
            }

            return $sale;
        }, 3);

        Log::info('Transaksi penjualan berhasil dibuat.', [
            'actor_id' => $actorId,
            'sale_id' => $sale->id,
            'sale_number' => $sale->sale_number,
            'total_amount' => $sale->total_amount,
            'item_count' => count($validated['items']),
        ]);

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    public function show(Sale $sale)
    {
        Gate::authorize('view transactions');

        $sale->load(['details', 'directPayment', 'order.payment']);

        return view('sales.show', compact('sale'));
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
