<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transaksi Pembelian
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
                                Riwayat Pembelian
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Kelola riwayat pembelian dan penambahan stok barang.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm text-gray-500">
                                {{ $purchases->total() }} transaksi
                            </span>

                            @can('manage transactions')
                                <a href="{{ route('purchases.create') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                    Tambah Pembelian
                                </a>
                            @endcan
                        </div>

                    </div>
                </div>

                <div class="px-6 py-4 border-b border-gray-200">

                    <form method="GET"
                        action="{{ route('purchases.index') }}"
                        class="flex flex-col lg:flex-row lg:items-end gap-3">

                        <div class="flex-1">
                            <x-input-label
                                for="search"
                                value="Pencarian"
                            />

                            <x-text-input
                                id="search"
                                name="search"
                                type="search"
                                class="mt-1 block w-full"
                                :value="$search"
                                maxlength="100"
                                placeholder="Cari nomor transaksi, supplier, atau petugas..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="w-full lg:w-48">
                            <x-input-label
                                for="date"
                                value="Tanggal Pembelian"
                            />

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
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700">
                                Cari
                            </button>

                            <a href="{{ route('purchases.index') }}"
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
                                <th class="px-6 py-3 font-medium">Nomor Pembelian</th>
                                <th class="px-6 py-3 font-medium">Tanggal</th>
                                <th class="px-6 py-3 font-medium">Supplier</th>
                                <th class="px-6 py-3 font-medium">Petugas</th>
                                <th class="px-6 py-3 font-medium">Jenis Barang</th>
                                <th class="px-6 py-3 font-medium">Total</th>
                                <th class="px-6 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($purchases as $purchase)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $purchases->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 break-all">
                                        {{ $purchase->purchase_number }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        {{ $purchase->purchase_date->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-900">
                                        {{ $purchase->supplier_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $purchase->operator_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $purchase->details_count }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        <x-money :amount="$purchase->total_amount" />
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('purchases.show', $purchase) }}"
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
                                            Tidak ada pembelian yang sesuai dengan pencarian.
                                        @else
                                            Belum ada transaksi pembelian.
                                        @endif

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($purchases->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $purchases->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
