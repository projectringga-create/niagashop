<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Penjualan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status"
                    class="px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Informasi Penjualan
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Rincian transaksi penjualan barang yang telah disimpan.
                            </p>
                        </div>

                        <span class="inline-flex px-3 py-1 rounded-md bg-green-50 text-green-700 text-sm font-medium">
                            Selesai
                        </span>

                    </div>
                </div>

                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                        <div>
                            <dt class="text-sm text-gray-500">
                                Nomor Penjualan
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900 break-all">
                                {{ $sale->sale_number }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">
                                Tanggal Penjualan
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900">
                                {{ $sale->sale_date->format('d/m/Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">
                                Nama Pembeli
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900">
                                {{ $sale->customer_name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">
                                Petugas
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900">
                                {{ $sale->operator_name }}
                            </dd>
                        </div>

                    </dl>
                </div>

                <div class="px-6 py-4 border-y border-gray-200">
                    <h3 class="font-semibold text-gray-900">
                        Detail Barang
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ $sale->details->count() }} jenis barang
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 font-medium">No.</th>
                                <th class="px-6 py-3 font-medium">SKU</th>
                                <th class="px-6 py-3 font-medium">Nama Barang</th>
                                <th class="px-6 py-3 font-medium text-right">Jumlah</th>
                                <th class="px-6 py-3 font-medium text-right">Harga Jual</th>
                                <th class="px-6 py-3 font-medium text-right">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($sale->details as $detail)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $detail->product_sku }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $detail->product_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700 text-right">
                                        {{ number_format($detail->quantity, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700 text-right whitespace-nowrap">
                                        <x-money :amount="$detail->selling_price" />
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 text-right whitespace-nowrap">
                                        <x-money :amount="$detail->subtotal" />
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada detail barang.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-5 border-t border-gray-200">

                    <div class="flex flex-wrap items-start justify-between gap-4">

                        <div>
                            <p class="text-sm text-gray-500">
                                Total Kuantitas
                            </p>

                            <p class="mt-1 font-medium text-gray-900">
                                {{ number_format($sale->details->sum('quantity'), 0, ',', '.') }} unit
                            </p>
                        </div>

                        <div class="sm:text-right">

                            <p class="text-sm text-gray-500">
                                Total Penjualan
                            </p>

                            <p class="mt-1 text-2xl font-semibold text-gray-900">
                                <x-money :amount="$sale->total_amount" />
                            </p>

                        </div>

                    </div>

                </div>

                @include('sales.partials.payment')

                <div class="px-6 py-5 border-t border-gray-200 flex flex-wrap items-center justify-end gap-3">

                    <a href="{{ route('sales.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Kembali
                    </a>

                    @can('manage transactions')
                        <a href="{{ route('sales.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Tambah Penjualan
                        </a>
                    @endcan

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
