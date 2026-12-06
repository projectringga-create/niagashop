<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view products');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $search = $validated['search'] ?? '';
        $categoryId = $validated['category_id'] ?? '';
        $status = $validated['status'] ?? '';

        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        $products = Product::with('category')
            ->withExists(['purchaseDetails', 'saleDetails', 'orderDetails'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('sku', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId !== '', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->appends($validated);

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status'
        ));
    }

    public function create()
    {
        Gate::authorize('create products');

        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create products');

        $validated = $request->validate(
            $this->validationRules()
        );

        $imagePath = $this->storeImage($request);

        try {
            $product = DB::transaction(function () use (
                $validated,
                $imagePath
            ) {
                $product = new Product(
                    Arr::except($validated, ['stock', 'image'])
                );

                $product->stock = $validated['stock'];
                $product->image = $imagePath;

                $product->save();

                return $product;
            });
        } catch (Throwable $exception) {
            $this->deleteImage($imagePath);

            throw $exception;
        }

        Log::info('Barang berhasil dibuat.', [
            'actor_id' => $request->user()->id,
            'product_id' => $product->id,
            'category_id' => $product->category_id,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('edit products');

        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        return view('products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        Gate::authorize('edit products');

        $validated = $request->validate(
            $this->validationRules($product)
        );

        $newImage = $this->storeImage($request);

        try {
            $oldImage = DB::transaction(function () use (
                $validated,
                $product,
                $newImage
            ) {
                $target = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldImage = $target->image;

                $target->fill(
                    Arr::except($validated, ['stock', 'image'])
                );

                if ($newImage !== null) {
                    $target->image = $newImage;
                }

                $target->save();

                return $oldImage;
            });
        } catch (Throwable $exception) {
            $this->deleteImage($newImage);

            throw $exception;
        }

        if ($newImage !== null && $oldImage !== $newImage) {
            $this->deleteImage($oldImage);
        }

        Log::info('Barang berhasil diperbarui.', [
            'actor_id' => $request->user()->id,
            'product_id' => $product->id,
            'image_updated' => $newImage !== null,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        Gate::authorize('delete products');

        $productId = $product->id;

        try {
            $imagePath = DB::transaction(function () use ($productId) {
                $target = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($target->stock > 0) {
                    throw ValidationException::withMessages([
                        'product' => 'Barang yang masih memiliki stok tidak dapat dihapus. Nonaktifkan barang tersebut jika diperlukan.',
                    ]);
                }

                if (
                    $target->purchaseDetails()->exists() ||
                    $target->saleDetails()->exists() ||
                    $target->orderDetails()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'product' => 'Barang tidak dapat dihapus karena memiliki riwayat pembelian, penjualan, atau pemesanan.',
                    ]);
                }

                $imagePath = $target->image;

                if (!$target->delete()) {
                    throw ValidationException::withMessages([
                        'product' => 'Barang gagal dihapus.',
                    ]);
                }

                return $imagePath;
            });
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1451) {
                throw ValidationException::withMessages([
                    'product' => 'Barang tidak dapat dihapus karena masih digunakan oleh data transaksi.',
                ]);
            }

            throw $exception;
        }

        $this->deleteImage($imagePath);

        Log::info('Barang berhasil dihapus.', [
            'actor_id' => $request->user()->id,
            'product_id' => $productId,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    private function validationRules(?Product $product = null): array
    {
        $skuRule = Rule::unique('products', 'sku');

        if ($product !== null) {
            $skuRule->ignore($product);
        }

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'sku' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                $skuRule,
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'purchase_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999999.99',
            ],
            'selling_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999999.99',
            ],
            'stock' => $product === null
                ? ['required', 'integer', 'min:0', 'max:2147483647']
                : ['prohibited'],
            'image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')
            ->store('products', 'public');

        if ($path === false) {
            throw ValidationException::withMessages([
                'image' => 'Gambar barang gagal disimpan.',
            ]);
        }

        return $path;
    }

    private function deleteImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'products/')) {
            return;
        }

        try {
            if (!Storage::disk('public')->delete($path)) {
                Log::warning('File gambar barang gagal dihapus.', [
                    'path' => $path,
                ]);
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
