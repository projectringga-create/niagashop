<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Informasi Barang
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Perbarui informasi barang {{ $product->name }}.
                    </p>
                </div>

                @include('products.form', ['product' => $product])

            </div>
        </div>
    </div>
</x-app-layout>
