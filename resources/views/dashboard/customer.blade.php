<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Customer
        </h2>
    </x-slot>

    @php
        $buttonClass = 'inline-flex items-center justify-center min-w-[144px] px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Selamat datang, {{ Auth::user()->name }}!
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Temukan barang yang kamu butuhkan dan pantau pemesanan melalui NiagaShop.
                    </p>

                </div>

                <div class="divide-y divide-gray-200">

                    @can('view products')
                        <div class="px-6 py-5 flex flex-wrap items-center justify-between gap-4">

                            <div>
                                <h4 class="font-medium text-gray-900">
                                    Katalog Barang
                                </h4>

                                <p class="mt-1 text-sm text-gray-600">
                                    Lihat produk, harga jual, dan ketersediaan stok.
                                </p>
                            </div>

                            <a href="{{ route('catalog.index') }}"
                                class="{{ $buttonClass }}">
                                Lihat Katalog
                            </a>

                        </div>
                    @endcan

                    @can('view orders')
                        <div class="px-6 py-5 flex flex-wrap items-center justify-between gap-4">

                            <div>
                                <h4 class="font-medium text-gray-900">
                                    Pesanan Saya
                                </h4>

                                <p class="mt-1 text-sm text-gray-600">
                                    Lihat riwayat, status pemesanan, dan pembayaran.
                                </p>
                            </div>

                            <a href="{{ route('orders.index') }}"
                                class="{{ $buttonClass }}">
                                Lihat Pesanan
                            </a>

                        </div>
                    @endcan

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
