<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view products');

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = $validated['search'] ?? '';

        $categories = Category::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->appends($validated);

        return view('categories.index', compact(
            'categories',
            'search'
        ));
    }

    public function create()
    {
        Gate::authorize('create products');

        return view('categories.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create products');

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $category = Category::create($validated);

        Log::info('Kategori barang berhasil dibuat.', [
            'actor_id' => $request->user()->id,
            'category_id' => $category->id,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        Gate::authorize('edit products');

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        Gate::authorize('edit products');

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $category->update($validated);

        Log::info('Kategori barang berhasil diperbarui.', [
            'actor_id' => $request->user()->id,
            'category_id' => $category->id,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category)
    {
        Gate::authorize('delete products');

        $categoryId = $category->id;

        try {
            DB::transaction(function () use ($categoryId) {
                $target = Category::whereKey($categoryId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($target->products()->exists()) {
                    throw ValidationException::withMessages([
                        'category' => 'Kategori tidak dapat dihapus karena masih memiliki barang.',
                    ]);
                }

                if (!$target->delete()) {
                    throw ValidationException::withMessages([
                        'category' => 'Kategori gagal dihapus.',
                    ]);
                }
            });
        } catch (QueryException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1451) {
                throw ValidationException::withMessages([
                    'category' => 'Kategori tidak dapat dihapus karena masih digunakan oleh data lain.',
                ]);
            }

            throw $exception;
        }

        Log::info('Kategori barang berhasil dihapus.', [
            'actor_id' => $request->user()->id,
            'category_id' => $categoryId,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
