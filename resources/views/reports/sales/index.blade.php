<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Penjualan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if ($errors->any())
                <div role="alert"
                    class="px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">

                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Periode Laporan
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Tentukan periode transaksi penjualan yang ingin ditampilkan.
                    </p>

                </div>

                <form method="GET"
                    action="{{ route('reports.sales.index') }}"
                    class="px-6 py-5 flex flex-col lg:flex-row lg:items-end gap-4">

                    <div class="flex-1">

                        <x-input-label
                            for="start_date"
                            value="Tanggal Awal"
                        />

                        <x-text-input
                            id="start_date"
                            name="start_date"
                            type="date"
                            class="mt-1 block w-full"
                            :value="$start_date"
                            required
                        />

                    </div>

                    <div class="flex-1">

                        <x-input-label
                            for="end_date"
                            value="Tanggal Akhir"
                        />

                        <x-text-input
                            id="end_date"
                            name="end_date"
                            type="date"
                            class="mt-1 block w-full"
                            :value="$end_date"
                            required
                        />

                    </div>

                    <div class="flex items-center gap-2">

                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Tampilkan
                        </button>

                        <a href="{{ route('reports.sales.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Ringkasan Penjualan
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Periode
                        {{ \Illuminate\Support\Carbon::parse($start_date)->format('d/m/Y') }}
                        sampai
                        {{ \Illuminate\Support\Carbon::parse($end_date)->format('d/m/Y') }}
                    </p>

                </div>

                <dl class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div>
                        <dt class="text-sm text-gray-500">
                            Total Penjualan
                        </dt>

                        <dd class="mt-2 text-xl font-semibold text-gray-900 break-words">
                            {{ $money($summary['total_revenue']) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Estimasi Modal
                        </dt>

                        <dd class="mt-2 text-xl font-semibold text-gray-900 break-words">
                            {{ $money($summary['estimated_cost']) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Estimasi Laba Kotor
                        </dt>

                        <dd class="mt-2 text-xl font-semibold text-gray-900 break-words">
                            {{ $money($summary['estimated_profit']) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Jumlah Transaksi
                        </dt>

                        <dd class="mt-2 text-xl font-semibold text-gray-900">
                            {{ number_format($summary['transaction_count'], 0, ',', '.') }}
                            transaksi
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Jumlah Barang Terjual
                        </dt>

                        <dd class="mt-2 text-xl font-semibold text-gray-900">
                            {{ number_format($summary['total_quantity'], 0, ',', '.') }}
                            unit
                        </dd>
                    </div>

                </dl>

                <div class="px-6 py-4 border-t border-gray-200 text-xs leading-relaxed text-gray-500">
                    Estimasi laba kotor dihitung menggunakan harga beli barang
                    yang tercatat saat transaksi. Nilai ini bukan laba bersih
                    maupun HPP berdasarkan metode akuntansi persediaan.
                    Total penjualan mencakup transaksi yang pembayarannya belum tercatat.
                </div>

            </div>

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">

                    <div>

                        <h3 class="text-lg font-semibold text-gray-900">
                            Rincian Penjualan
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Daftar transaksi penjualan pada periode terpilih.
                        </p>

                    </div>

                    <div class="flex flex-wrap items-center gap-4">

                        <span class="text-sm text-gray-500">
                            {{ $sales->total() }} transaksi
                        </span>

                        <a href="{{ route('reports.sales.pdf', [
                            'start_date' => $start_date,
                            'end_date' => $end_date,
                        ]) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Cetak PDF
                        </a>

                    </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">

                            <tr>
                                <th class="px-6 py-3 font-medium">
                                    No.
                                </th>

                                <th class="px-6 py-3 font-medium">
                                    Nomor Penjualan
                                </th>

                                <th class="px-6 py-3 font-medium">
                                    Tanggal
                                </th>

                                <th class="px-6 py-3 font-medium">
                                    Pembeli
                                </th>

                                <th class="px-6 py-3 font-medium">
                                    Petugas
                                </th>

                                <th class="px-6 py-3 font-medium text-right">
                                    Jumlah
                                </th>

                                <th class="px-6 py-3 font-medium">
                                    Pembayaran
                                </th>

                                <th class="px-6 py-3 font-medium text-right">
                                    Total
                                </th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($sales as $sale)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $sales->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 break-all">

                                        <a href="{{ route('sales.show', $sale) }}"
                                            class="hover:underline">
                                            {{ $sale->sale_number }}
                                        </a>

                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        {{ $sale->sale_date->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-900 break-words">
                                        {{ $sale->customer_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 break-words">
                                        {{ $sale->operator_name }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        {{ number_format($sale->total_quantity ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        @include('reports.sales.partials.payment-status')
                                    </td>

                                    <td class="px-6 py-4 text-right font-medium whitespace-nowrap">
                                        {{ $money($sale->total_amount) }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada transaksi penjualan pada periode terpilih.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        <tfoot class="bg-gray-50 border-t border-gray-200">

                            <tr>

                                <td colspan="7"
                                    class="px-6 py-4 font-semibold text-gray-900">
                                    Total Penjualan Seluruh Periode
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-900 text-right whitespace-nowrap">
                                    {{ $money($summary['total_revenue']) }}
                                </td>

                            </tr>

                        </tfoot>

                    </table>

                </div>

                @if ($sales->hasPages())

                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $sales->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>
