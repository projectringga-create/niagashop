<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'storefront-layout'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <a href="{{ route('catalog.index') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                &larr; Kembali ke Katalog
            </a>

            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">

                <div class="grid grid-cols-1 md:grid-cols-2">

                    <div class="p-6 border-b md:border-b-0 md:border-r border-gray-200 flex items-center justify-center">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-80 object-contain"
                            />
                        @else
                            <div class="w-full h-80 bg-gray-50 flex items-center justify-center text-gray-500 text-sm">
                                Tidak ada gambar
                            </div>
                        @endif

                    </div>

                    <div class="p-6 sm:p-8">

                        <p class="text-sm text-gray-500">
                            {{ $product->category->name }}
                        </p>

                        <h3 class="mt-2 text-2xl font-semibold text-gray-900">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            SKU: {{ $product->sku }}
                        </p>

                        <p class="mt-6 text-2xl font-semibold text-gray-900">
                            <x-money :amount="$product->selling_price" />
                        </p>

                        <p class="mt-3 text-sm {{ $product->stock > 0 ? 'text-gray-600' : 'text-red-600' }}">
                            {{ $product->stock > 0
                                ? 'Stok tersedia: ' . $product->stock . ' unit'
                                : 'Stok habis' }}
                        </p>

                        <div class="mt-6 pt-6 border-t border-gray-200">

                            <h4 class="font-medium text-gray-900">
                                Deskripsi Barang
                            </h4>

                            <p class="mt-2 text-sm leading-relaxed text-gray-600 whitespace-pre-line break-words">
                                {{ $product->description ?: 'Belum ada deskripsi barang.' }}
                            </p>

                        </div>

                        <div class="mt-8">

                            @if (auth()->guest() || (auth()->user()->hasRole('customer') && auth()->user()->can('view orders')))
                                @if ($product->stock > 0)
                                    <a href="{{ route('orders.create', ['product_id' => $product->id]) }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                        Pesan Barang
                                    </a>
                                    @guest
                                        <p class="mt-2 text-sm text-gray-500">
                                            Silakan login untuk melanjutkan pemesanan.
                                        </p>
                                    @endguest
                                @else
                                    <button type="button" disabled
                                        class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-200 rounded-md text-sm text-gray-400 cursor-not-allowed">
                                        Stok Habis
                                    </button>
                                @endif
                            @endif

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-dynamic-component>
