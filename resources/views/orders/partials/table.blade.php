<div class="overflow-x-auto">
    <table class="w-full text-sm text-left">

        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th class="px-6 py-3 font-medium">No.</th>
                <th class="px-6 py-3 font-medium">Nomor Pesanan</th>
                <th class="px-6 py-3 font-medium">Tanggal</th>

                @if ($isStaff)
                    <th class="px-6 py-3 font-medium">Customer</th>
                @endif

                <th class="px-6 py-3 font-medium">Jenis Barang</th>
                <th class="px-6 py-3 font-medium">Total</th>
                <th class="px-6 py-3 font-medium">Status Pesanan</th>
                <th class="px-6 py-3 font-medium">Pembayaran</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">

            @forelse ($orders as $order)

                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 text-gray-600">
                        {{ $orders->firstItem() + $loop->index }}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900 break-all">
                        {{ $order->order_number }}
                    </td>

                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                        {{ $order->order_date->format('d/m/Y') }}
                    </td>

                    @if ($isStaff)
                        <td class="px-6 py-4 text-gray-900">
                            {{ $order->customer_name }}
                        </td>
                    @endif

                    <td class="px-6 py-4 text-gray-600">
                        {{ $order->details_count }}
                    </td>

                    <td class="px-6 py-4 font-medium whitespace-nowrap">
                        <x-money :amount="$order->total_amount" />
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusClass = match ($order->status) {
                                'completed' => 'bg-green-50 text-green-700',
                                'processing' => 'bg-blue-50 text-blue-700',
                                'cancelled' => 'bg-red-50 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <span class="inline-flex px-2 py-1 rounded-md text-xs {{ $statusClass }}">
                            {{ $order->statusLabel() }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $order->payment?->statusLabel() ?? 'Belum Bayar' }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route($isStaff ? 'staff.orders.show' : 'orders.show', $order) }}"
                            class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">
                            Detail
                        </a>
                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="{{ $isStaff ? 9 : 8 }}"
                        class="px-6 py-8 text-center text-gray-500">
                        Tidak ada pemesanan untuk ditampilkan.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>
</div>

@if ($orders->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $orders->links() }}
    </div>
@endif
