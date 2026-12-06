<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transaksi Penjualan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div role="status"
                    class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 sm:rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Riwayat Penjualan
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Kelola riwayat penjualan dan pengurangan stok barang.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm text-gray-500">
                                {{ $sales->total() }} transaksi
                            </span>

                            @can('manage transactions')
                                <a href="{{ route('sales.create') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                    Tambah Penjualan
                                </a>
                            @endcan
                        </div>

                    </div>
                </div>

                <div class="px-6 py-4 border-b border-gray-200">

                    <form method="GET"
                        action="{{ route('sales.index') }}"
                        class="flex flex-col lg:flex-row lg:items-end gap-3">

                        <div class="flex-1">
                            <x-input-label for="search" value="Pencarian" />

                            <x-text-input
                                id="search"
                                name="search"
                                type="search"
                                class="mt-1 block w-full"
                                :value="$search"
                                maxlength="100"
                                placeholder="Cari nomor transaksi, pembeli, atau petugas..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="w-full lg:w-48">
                            <x-input-label for="date" value="Tanggal Penjualan" />

                            <x-text-input
                                id="date"
                                name="date"
                                type="date"
                                class="mt-1 block w-full"
                                :value="$date"
                            />

                            <x-input-error
                                :messages="$errors->get('date')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex items-center gap-2">

                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                Cari
                            </button>

                            <a href="{{ route('sales.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Reset
                            </a>

                        </div>

                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 font-medium">No.</th>
                                <th class="px-6 py-3 font-medium">Nomor Penjualan</th>
                                <th class="px-6 py-3 font-medium">Tanggal</th>
                                <th class="px-6 py-3 font-medium">Pembeli</th>
                                <th class="px-6 py-3 font-medium">Petugas</th>
                                <th class="px-6 py-3 font-medium">Jenis Barang</th>
                                <th class="px-6 py-3 font-medium">Total</th>
                                <th class="px-6 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($sales as $sale)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $sales->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 break-all">
                                        {{ $sale->sale_number }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        {{ $sale->sale_date->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-900">
                                        {{ $sale->customer_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $sale->operator_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $sale->details_count }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        <x-money :amount="$sale->total_amount" />
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">

                                        <a href="{{ route('sales.show', $sale) }}"
                                            class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-8 text-center text-gray-500">

                                        @if ($search !== '' || $date !== '')
                                            Tidak ada penjualan yang sesuai dengan pencarian.
                                        @else
                                            Belum ada transaksi penjualan.
                                        @endif

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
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
