<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'storefront-layout'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Katalog Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border border-gray-200 rounded-lg">
                <div class="px-6 py-5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Daftar Produk
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Temukan barang yang tersedia untuk dipesan.
                        </p>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ $products->total() }} produk
                    </span>
                </div>

                <form method="GET"
                    action="{{ route('catalog.index') }}"
                    class="px-6 py-4 flex flex-col lg:flex-row lg:items-end gap-3">

                    <div class="flex-1">
                        <x-input-label for="search" value="Pencarian" />

                        <x-text-input
                            id="search"
                            name="search"
                            type="search"
                            class="mt-1 block w-full"
                            :value="$search"
                            maxlength="100"
                            placeholder="Cari nama barang atau SKU..."
                        />

                        <x-input-error
                            :messages="$errors->get('search')"
                            class="mt-2"
                        />
                    </div>

                    <div class="w-full lg:w-64">
                        <x-input-label for="category_id" value="Kategori" />

                        <select
                            id="category_id"
                            name="category_id"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                            <option value="">Semua Kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string) $categoryId === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <x-input-error
                            :messages="$errors->get('category_id')"
                            class="mt-2"
                        />
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700">
                            Cari
                        </button>

                        <a href="{{ route('catalog.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse ($products as $product)
                    <article class="bg-white border border-gray-200 rounded-lg overflow-hidden flex flex-col">

                        <a href="{{ route('catalog.show', $product) }}"
                            class="block bg-white border-b border-gray-200">

                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    class="w-full h-48 object-contain p-4"
                                />
                            @else
                                <div class="h-48 flex items-center justify-center bg-gray-50 text-sm text-gray-500">
                                    Tidak ada gambar
                                </div>
                            @endif

                        </a>

                        <div class="p-5 flex flex-col flex-1">
                            <p class="text-xs text-gray-500">
                                {{ $product->category->name }}
                            </p>

                            <h3 class="mt-1 font-medium text-gray-900">
                                <a href="{{ route('catalog.show', $product) }}"
                                    class="hover:underline">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $product->sku }}
                            </p>

                            <p class="mt-4 text-lg font-semibold text-gray-900">
                                <x-money :amount="$product->selling_price" />
                            </p>

                            <p class="mt-1 text-sm {{ $product->stock > 0 ? 'text-gray-600' : 'text-red-600' }}">
                                {{ $product->stock > 0
                                    ? 'Stok tersedia: ' . $product->stock
                                    : 'Stok habis' }}
                            </p>

                            <div class="mt-auto pt-5">
                                <a href="{{ route('catalog.show', $product) }}"
                                    class="flex justify-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>

                    </article>
                @empty
                    <div class="col-span-full bg-white border border-gray-200 rounded-lg px-6 py-10 text-center text-sm text-gray-500">
                        Tidak ada barang yang tersedia atau sesuai pencarian.
                    </div>
                @endforelse

            </div>

            @if ($products->hasPages())
                <div>
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
</x-dynamic-component>
