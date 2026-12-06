<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pemesanan
        </h2>
    </x-slot>

    @php
        $payment = $order->payment;

        $canPay = !$isStaff
            && $order->status === 'pending'
            && (!$payment || $payment->status === 'rejected');

        $canCancel = $order->status === 'pending'
            && (!$payment || $payment->status === 'rejected');

        $statusClass = match ($order->status) {
            'completed' => 'bg-green-50 text-green-700',
            'processing' => 'bg-blue-50 text-blue-700',
            'cancelled' => 'bg-red-50 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };

        $buttonPrimary = 'inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2';

        $buttonSecondary = 'inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50';

        $buttonDanger = 'inline-flex items-center px-4 py-2 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div role="status"
                    class="px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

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

                <div class="px-6 py-5 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Informasi Pemesanan
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            Rincian barang dan status pemesanan.
                        </p>
                    </div>

                    <span class="inline-flex px-3 py-1 rounded-md text-sm font-medium {{ $statusClass }}">
                        {{ $order->statusLabel() }}
                    </span>

                </div>

                <dl class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <dt class="text-sm text-gray-500">
                            Nomor Pesanan
                        </dt>

                        <dd class="mt-1 font-medium text-gray-900 break-all">
                            {{ $order->order_number }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Tanggal Pemesanan
                        </dt>

                        <dd class="mt-1 font-medium text-gray-900">
                            {{ $order->order_date->format('d/m/Y') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Nama Customer
                        </dt>

                        <dd class="mt-1 font-medium text-gray-900">
                            {{ $order->customer_name }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm text-gray-500">
                            Status Pembayaran
                        </dt>

                        <dd class="mt-1 font-medium text-gray-900">
                            {{ $payment?->statusLabel() ?? 'Belum Bayar' }}
                        </dd>
                    </div>

                </dl>

                <div class="px-6 py-4 border-y border-gray-200">
                    <h3 class="font-semibold text-gray-900">
                        Detail Barang
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ $order->details->count() }} jenis barang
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

                            @foreach ($order->details as $detail)
                                <tr>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $detail->product_sku }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $detail->product_name }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        {{ $detail->quantity }}
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <x-money :amount="$detail->selling_price" />
                                    </td>

                                    <td class="px-6 py-4 text-right font-medium whitespace-nowrap">
                                        <x-money :amount="$detail->subtotal" />
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>

                <div class="px-6 py-5 border-t border-gray-200 flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <p class="text-sm text-gray-500">
                            Total Kuantitas
                        </p>

                        <p class="mt-1 font-medium">
                            {{ $order->details->sum('quantity') }} unit
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="text-sm text-gray-500">
                            Total Pemesanan
                        </p>

                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            <x-money :amount="$order->total_amount" />
                        </p>
                    </div>

                </div>

            </div>

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Informasi Pembayaran
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Konfirmasi dan verifikasi pembayaran pesanan.
                    </p>

                </div>

                <div class="p-6 space-y-6">

                    @if ($payment)

                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <dt class="text-sm text-gray-500">
                                    Metode Pembayaran
                                </dt>

                                <dd class="mt-1 font-medium">
                                    {{ $payment->methodLabel() }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm text-gray-500">
                                    Nomor Referensi
                                </dt>

                                <dd class="mt-1 font-medium break-all">
                                    {{ $payment->payment_reference }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm text-gray-500">
                                    Nominal Pembayaran
                                </dt>

                                <dd class="mt-1 font-medium">
                                    <x-money :amount="$payment->amount" />
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm text-gray-500">
                                    Status Pembayaran
                                </dt>

                                <dd class="mt-1 font-medium">
                                    {{ $payment->statusLabel() }}
                                </dd>
                            </div>

                            @if ($isStaff && $payment->verifier_name)
                                <div>
                                    <dt class="text-sm text-gray-500">
                                        Petugas Pemeriksa
                                    </dt>

                                    <dd class="mt-1 font-medium">
                                        {{ $payment->verifier_name }}
                                    </dd>
                                </div>
                            @endif

                            @if ($payment->verified_at)
                                <div>
                                    <dt class="text-sm text-gray-500">
                                        Waktu Verifikasi
                                    </dt>

                                    <dd class="mt-1 font-medium">
                                        {{ $payment->verified_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </dd>
                                </div>
                            @endif

                        </dl>

                        @if ($payment->status === 'rejected')
                            <div class="px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">
                                <p class="font-medium">
                                    Alasan Penolakan
                                </p>

                                <p class="mt-1">
                                    {{ $payment->rejection_reason }}
                                </p>
                            </div>
                        @endif

                    @else

                        <p class="text-sm text-gray-600">
                            Belum ada konfirmasi pembayaran.
                        </p>

                    @endif

                    @if ($canPay)
                        <form method="POST"
                            action="{{ route('orders.payment.store', $order) }}"
                            class="space-y-5">

                            @csrf

                            <div class="border-t border-gray-200 pt-5">
                                <h4 class="font-medium text-gray-900">
                                    Konfirmasi Pembayaran
                                </h4>

                                <p class="mt-1 text-sm text-gray-600">
                                    Pembayaran dicatat dan diverifikasi secara manual.
                                    Mode UAS ini tidak melakukan transfer dana sebenarnya.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <x-input-label
                                        for="payment_method"
                                        value="Metode Pembayaran"
                                    />

                                    <select
                                        id="payment_method"
                                        name="payment_method"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                        required>
                                        <option value="bank_transfer">
                                            Transfer Bank
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <x-input-label
                                        for="payment_reference"
                                        value="Nomor Referensi"
                                    />

                                    <x-text-input
                                        id="payment_reference"
                                        name="payment_reference"
                                        type="text"
                                        class="mt-1 block w-full"
                                        :value="old('payment_reference')"
                                        minlength="5"
                                        maxlength="100"
                                        pattern="[A-Za-z0-9_\-]+"
                                        placeholder="Masukkan nomor referensi"
                                        required
                                    />
                                </div>

                                <div>
                                    <x-input-label
                                        for="amount"
                                        value="Nominal Pembayaran (Rp)"
                                    />

                                    <x-text-input
                                        id="amount"
                                        name="amount"
                                        type="number"
                                        class="mt-1 block w-full"
                                        :value="old('amount', $order->total_amount)"
                                        min="0.01"
                                        step="0.01"
                                        required
                                    />
                                </div>

                            </div>

                            <button type="submit" class="{{ $buttonPrimary }}">
                                Kirim Konfirmasi Pembayaran
                            </button>

                        </form>
                    @endif

                    @if ($isStaff
                        && $order->status === 'pending'
                        && $payment?->status === 'pending')

                        @can('manage orders')
                            @can('manage transactions')

                                <div class="pt-5 border-t border-gray-200 space-y-5">

                                    <form method="POST"
                                        action="{{ route('staff.orders.payment.verify', $order) }}"
                                        x-data
                                        x-on:submit.prevent="if (window.confirm('Pastikan pembayaran sudah diperiksa. Verifikasi pembayaran ini?')) $el.submit()">

                                        @csrf

                                        <button type="submit" class="{{ $buttonPrimary }}">
                                            Verifikasi Pembayaran
                                        </button>

                                    </form>

                                    <form method="POST"
                                        action="{{ route('staff.orders.payment.reject', $order) }}"
                                        class="space-y-3">

                                        @csrf

                                        <div>
                                            <x-input-label
                                                for="rejection_reason"
                                                value="Alasan Penolakan"
                                            />

                                            <textarea
                                                id="rejection_reason"
                                                name="rejection_reason"
                                                rows="3"
                                                maxlength="500"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                                required>{{ old('rejection_reason') }}</textarea>
                                        </div>

                                        <button type="submit" class="{{ $buttonDanger }}">
                                            Tolak Pembayaran
                                        </button>

                                    </form>

                                </div>

                            @endcan
                        @endcan

                    @endif

                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg px-6 py-5">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <a href="{{ route($isStaff ? 'staff.orders.index' : 'orders.index') }}"
                        class="{{ $buttonSecondary }}">
                        Kembali
                    </a>

                    <div class="flex flex-wrap items-center gap-3">

                        @if ($isStaff)

                            @can('manage orders')

                                @if ($canCancel)

                                    <form method="POST"
                                        action="{{ route('staff.orders.cancel', $order) }}"
                                        x-data
                                        x-on:submit.prevent="if (window.confirm('Batalkan pesanan ini?')) $el.submit()">

                                        @csrf

                                        <button type="submit" class="{{ $buttonDanger }}">
                                            Batalkan Pesanan
                                        </button>

                                    </form>

                                @endif

                                @can('manage transactions')

                                    @if ($order->status === 'processing'
                                        && $payment?->status === 'verified'
                                        && !$order->sale_id)

                                        <form method="POST"
                                            action="{{ route('staff.orders.complete', $order) }}"
                                            x-data
                                            x-on:submit.prevent="if (window.confirm('Selesaikan pesanan dan kurangi stok barang?')) $el.submit()">

                                            @csrf

                                            <button type="submit" class="{{ $buttonPrimary }}">
                                                Selesaikan Pesanan
                                            </button>

                                        </form>

                                    @endif

                                @endcan

                            @endcan

                            @can('view transactions')

                                @if ($order->sale_id)
                                    <a href="{{ route('sales.show', $order->sale_id) }}"
                                        class="{{ $buttonPrimary }}">
                                        Lihat Penjualan
                                    </a>
                                @endif

                            @endcan

                        @elseif ($canCancel)

                            <form method="POST"
                                action="{{ route('orders.cancel', $order) }}"
                                x-data
                                x-on:submit.prevent="if (window.confirm('Batalkan pesanan ini?')) $el.submit()">

                                @csrf

                                <button type="submit" class="{{ $buttonDanger }}">
                                    Batalkan Pesanan
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
