<div class="px-6 py-5 border-t border-gray-200 space-y-5">

    <div>
        <h3 class="font-semibold text-gray-900">
            Informasi Pembayaran
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Informasi penerimaan pembayaran transaksi penjualan.
        </p>
    </div>

    @error('payment')
        <div role="alert"
            class="px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    @if ($sale->order)

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <div>
                <dt class="text-sm text-gray-500">
                    Sumber Penjualan
                </dt>

                <dd class="mt-1 font-medium text-gray-900">
                    Pemesanan Customer
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Metode Pembayaran
                </dt>

                <dd class="mt-1 font-medium text-gray-900">
                    {{ $sale->order->payment?->methodLabel() ?? '-' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Status Pembayaran
                </dt>

                <dd class="mt-1 font-medium {{ $sale->order->payment?->status === 'verified' ? 'text-green-700' : 'text-gray-700' }}">
                    {{ $sale->order->payment?->statusLabel() ?? 'Belum Tercatat' }}
                </dd>
            </div>

        </dl>

        <p class="text-sm text-gray-600">
            Pembayaran dikelola melalui transaksi pemesanan Customer.
        </p>

        @can('view orders')
            <a href="{{ route('staff.orders.show', $sale->order) }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                Lihat Pemesanan
            </a>
        @endcan

    @elseif ($sale->directPayment)

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <dt class="text-sm text-gray-500">
                    Metode Pembayaran
                </dt>

                <dd class="mt-1 font-medium">
                    Tunai
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Status Pembayaran
                </dt>

                <dd class="mt-1 font-medium text-green-700">
                    Lunas
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Nominal Pembayaran
                </dt>

                <dd class="mt-1 font-medium">
                    <x-money :amount="$sale->directPayment->amount" />
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Petugas Penerima
                </dt>

                <dd class="mt-1 font-medium">
                    {{ $sale->directPayment->receiver_name }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Waktu Pembayaran
                </dt>

                <dd class="mt-1 font-medium">
                    {{ $sale->directPayment->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                </dd>
            </div>

        </dl>

    @else

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <dt class="text-sm text-gray-500">
                    Sumber Penjualan
                </dt>

                <dd class="mt-1 font-medium">
                    Penjualan Langsung
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">
                    Status Pembayaran
                </dt>

                <dd class="mt-1 font-medium text-gray-700">
                    Belum Tercatat
                </dd>
            </div>

        </dl>

        @can('manage transactions')

            @if ((string) $sale->total_amount === '0.00')

                <p class="text-sm text-gray-600">
                    Transaksi bernilai nol tidak memerlukan penerimaan tunai.
                </p>

            @else

                <form method="POST"
                    action="{{ route('sales.payment.store', $sale) }}"
                    class="pt-5 border-t border-gray-200 space-y-5">

                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <x-input-label value="Metode Pembayaran" />

                            <div class="mt-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm">
                                Tunai
                            </div>
                        </div>

                        <div>
                            <x-input-label for="amount" value="Nominal Pembayaran (Rp)" />

                            <x-text-input
                                id="amount"
                                name="amount"
                                type="number"
                                min="0.01"
                                step="0.01"
                                class="mt-1 block w-full"
                                :value="old('amount')"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('amount')"
                                class="mt-2"
                            />
                        </div>

                    </div>

                    <p class="text-sm text-gray-600">
                        Nominal harus sesuai dengan total penjualan.
                    </p>

                    <div>
                        <label class="flex items-start gap-2 text-sm text-gray-700">

                            <input
                                type="checkbox"
                                name="confirmed"
                                value="1"
                                class="mt-0.5 rounded border-gray-300 text-gray-900 focus:ring-gray-500"
                                required
                            />

                            <span>
                                Saya telah menerima pembayaran tunai sesuai nominal transaksi.
                            </span>

                        </label>

                        <x-input-error
                            :messages="$errors->get('confirmed')"
                            class="mt-2"
                        />
                    </div>

                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Catat Pembayaran
                    </button>

                </form>

            @endif

        @endcan

    @endif

</div>
