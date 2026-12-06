<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pesanan Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div role="status"
                    class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Riwayat Pemesanan
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Pantau status pemesanan dan pembayaran kamu.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <span class="text-sm text-gray-500">
                            {{ $orders->total() }} pesanan
                        </span>

                        <a href="{{ route('orders.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700">
                            Buat Pesanan
                        </a>
                    </div>

                </div>

                @include('orders.partials.table', ['isStaff' => false])

            </div>
        </div>
    </div>
</x-app-layout>
