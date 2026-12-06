<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('catalog.index'));
        }

        $validated = $validator->validated();

        $search = $validated['search'] ?? '';
        $categoryId = $validated['category_id'] ?? '';

        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        $products = Product::query()
            ->select([
                'id',
                'category_id',
                'sku',
                'name',
                'description',
                'selling_price',
                'stock',
                'image',
                'is_active',
            ])
            ->with('category:id,name')
            ->where('is_active', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('sku', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId !== '', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->paginate(12)
            ->appends($validated);

        return view('catalog.index', compact(
            'products',
            'categories',
            'search',
            'categoryId'
        ));
    }

    public function show(int $product)
    {
        $product = Product::query()
            ->select([
                'id',
                'category_id',
                'sku',
                'name',
                'description',
                'selling_price',
                'stock',
                'image',
                'is_active',
            ])
            ->with('category:id,name')
            ->where('is_active', true)
            ->findOrFail($product);

        return view('catalog.show', compact('product'));
    }
}
