<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pemesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Daftar Pemesanan
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Kelola pemesanan dan pembayaran Customer.
                        </p>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ $orders->total() }} pesanan
                    </span>

                </div>

                <div class="px-6 py-4 border-b border-gray-200">

                    <form method="GET"
                        action="{{ route('staff.orders.index') }}"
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
                                placeholder="Cari nomor pesanan atau nama Customer..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="w-full lg:w-64">
                            <x-input-label for="status" value="Status Pesanan" />

                            <select id="status"
                                name="status"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                                <option value="">Semua Status</option>

                                <option value="pending" @selected($status === 'pending')>
                                    Menunggu Pembayaran
                                </option>

                                <option value="processing" @selected($status === 'processing')>
                                    Diproses
                                </option>

                                <option value="completed" @selected($status === 'completed')>
                                    Selesai
                                </option>

                                <option value="cancelled" @selected($status === 'cancelled')>
                                    Dibatalkan
                                </option>
                            </select>

                            <x-input-error
                                :messages="$errors->get('status')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700">
                                Cari
                            </button>

                            <a href="{{ route('staff.orders.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Reset
                            </a>
                        </div>

                    </form>

                </div>

                @include('orders.partials.table', ['isStaff' => true])

            </div>
        </div>
    </div>
</x-app-layout>
