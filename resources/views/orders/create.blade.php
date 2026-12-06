<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Pemesanan
        </h2>
    </x-slot>

    @php
        $options = $products->map(fn ($product) => [
            'id' => (string) $product->id,
            'label' => $product->sku . ' - ' . $product->name,
            'price' => (string) $product->selling_price,
            'stock' => $product->stock,
        ])->values()->toArray();

        $oldItems = old('items', [
            [
                'product_id' => $selectedProductId ?? '',
                'quantity' => '1',
            ],
        ]);

        if (!is_array($oldItems) || count($oldItems) === 0) {
            $oldItems = [[]];
        }

        $rows = [];

        foreach (array_slice($oldItems, 0, 50, true) as $index => $item) {
            $item = is_array($item) ? $item : [];

            $rows[] = [
                'id' => count($rows),
                'product_id' => is_scalar($item['product_id'] ?? null)
                    ? (string) $item['product_id'] : '',
                'quantity' => is_scalar($item['quantity'] ?? null)
                    ? (string) $item['quantity'] : '1',
                'errors' => [
                    'product_id' => $errors->first("items.$index.product_id"),
                    'quantity' => $errors->first("items.$index.quantity"),
                    'general' => $errors->first("items.$index"),
                ],
            ];
        }

        $token = old('request_token', $requestToken);

        if (!is_string($token) || !\Illuminate\Support\Str::isUuid($token)) {
            $token = $requestToken;
        }
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Informasi Pemesanan
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Pilih barang yang ingin kamu pesan.
                    </p>
                </div>

                <form method="POST"
                    action="{{ route('orders.store') }}"
                    class="p-6 space-y-6"

                    x-data="{
                        products: @js($options),
                        rows: @js($rows),
                        nextId: @js(count($rows)),
                        submitting: false,

                        addRow() {
                            if (this.rows.length >= 50) return;

                            this.rows.push({
                                id: this.nextId++,
                                product_id: '',
                                quantity: '1',
                                errors: {}
                            });
                        },

                        removeRow(index) {
                            if (this.rows.length > 1) {
                                this.rows.splice(index, 1);
                            }
                        },

                        selectedProduct(row) {
                            return this.products.find(
                                p => p.id === String(row.product_id)
                            );
                        },

                        duplicate(row) {
                            return row.product_id && this.rows.filter(
                                r => String(r.product_id) === String(row.product_id)
                            ).length > 1;
                        },

                        stockExceeded(row) {
                            const p = this.selectedProduct(row);

                            return p
                                ? Number(row.quantity) > p.stock
                                : false;
                        },

                        priceMinor(row) {
                            const product = this.selectedProduct(row);

                            if (!product) return 0n;

                            const parts = product.price.split('.');

                            return BigInt(parts[0]) * 100n
                                + BigInt((parts[1] ?? '').padEnd(2, '0'));
                        },

                        subtotal(row) {
                            const quantity = String(row.quantity ?? '');

                            if (!/^[0-9]{1,7}$/.test(quantity)) {
                                return 0n;
                            }

                            const units = BigInt(quantity);

                            if (units < 1n || units > 1000000n) {
                                return 0n;
                            }

                            return this.priceMinor(row) * units;
                        },

                        total() {
                            return this.rows.reduce(
                                (sum, row) => sum + this.subtotal(row),
                                0n
                            );
                        },

                        money(value) {
                            return 'Rp ' +
                                (value / 100n).toLocaleString('id-ID') +
                                ',' +
                                String(value % 100n).padStart(2, '0');
                        },

                        canSubmit() {
                            return !this.submitting
                                && this.rows.length > 0
                                && this.rows.every(row => {
                                    const product = this.selectedProduct(row);
                                    const quantity = Number(row.quantity);

                                    return product
                                        && Number.isInteger(quantity)
                                        && quantity >= 1
                                        && quantity <= 1000000
                                        && !this.stockExceeded(row)
                                        && !this.duplicate(row);
                                })
                                && this.total() > 0n
                                && this.total() <= 999999999999999999n;
                        }
                    }"

                    x-on:submit="
                        if (!canSubmit()) {
                            $event.preventDefault();
                        } else {
                            submitting = true;
                        }
                    ">

                    @csrf

                    <input type="hidden"
                        name="request_token"
                        value="{{ $token }}">

                    <x-input-error
                        :messages="$errors->get('request_token')"
                    />

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <dt class="text-sm text-gray-500">
                                Nama Customer
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900">
                                {{ auth()->user()->name }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">
                                Tanggal Pemesanan
                            </dt>

                            <dd class="mt-1 font-medium text-gray-900">
                                {{ now('Asia/Jakarta')->format('d/m/Y') }}
                            </dd>
                        </div>

                    </dl>

                    <div class="pt-6 border-t border-gray-200">

                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    Detail Barang
                                </h3>

                                <p class="mt-1 text-sm text-gray-600">
                                    Tentukan barang dan jumlah pemesanan.
                                </p>
                            </div>

                            <button type="button"
                                x-on:click="addRow()"
                                x-bind:disabled="rows.length >= 50 || products.length === 0"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                                Tambah Barang
                            </button>
                        </div>

                        @if ($products->isEmpty())
                            <p class="mb-4 text-sm text-gray-600">
                                Belum ada barang dengan stok tersedia.
                            </p>
                        @endif

                        <x-input-error
                            :messages="$errors->get('items')"
                            class="mb-3"
                        />

                        <div class="space-y-4">

                            <template x-for="(row, index) in rows" :key="row.id">

                                <div class="border border-gray-200 rounded-md p-4">

                                    <div class="flex items-center justify-between mb-4">
                                        <p class="font-medium text-sm text-gray-900">
                                            Barang <span x-text="index + 1"></span>
                                        </p>

                                        <button type="button"
                                            x-on:click="removeRow(index)"
                                            x-bind:disabled="rows.length === 1"
                                            class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 disabled:opacity-50">
                                            Hapus
                                        </button>
                                    </div>

                                    <p x-show="row.errors.general"
                                        x-text="row.errors.general"
                                        class="mb-3 text-sm text-red-600"></p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                                        <div>
                                            <label x-bind:for="'product_' + row.id"
                                                class="block font-medium text-sm text-gray-700">
                                                Barang
                                            </label>

                                            <select
                                                x-bind:id="'product_' + row.id"
                                                x-bind:name="'items[' + index + '][product_id]'"
                                                x-model="row.product_id"
                                                x-on:change="row.errors.product_id = ''; row.errors.quantity = '';"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required>

                                                <option value="">Pilih Barang</option>

                                                <template x-for="product in products" :key="product.id">
                                                    <option
                                                        x-bind:value="product.id"
                                                        x-text="product.label">
                                                    </option>
                                                </template>
                                            </select>

                                            <p x-show="selectedProduct(row)"
                                                class="mt-2 text-xs text-gray-500">
                                                Stok tersedia:
                                                <span x-text="selectedProduct(row)?.stock ?? 0"></span>
                                            </p>

                                            <p x-show="duplicate(row)"
                                                class="mt-2 text-sm text-red-600">
                                                Barang sudah dipilih pada baris lain.
                                            </p>

                                            <p x-show="row.errors.product_id"
                                                x-text="row.errors.product_id"
                                                class="mt-2 text-sm text-red-600"></p>
                                        </div>

                                        <div>
                                            <label x-bind:for="'quantity_' + row.id"
                                                class="block font-medium text-sm text-gray-700">
                                                Jumlah
                                            </label>

                                            <input
                                                type="number"
                                                x-bind:id="'quantity_' + row.id"
                                                x-bind:name="'items[' + index + '][quantity]'"
                                                x-model="row.quantity"
                                                x-on:input="row.errors.quantity = ''"
                                                min="1"
                                                x-bind:max="Math.min(selectedProduct(row)?.stock ?? 1000000, 1000000)"
                                                step="1"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required
                                            />

                                            <p x-show="stockExceeded(row)"
                                                class="mt-2 text-sm text-red-600">
                                                Stok barang tidak mencukupi.
                                            </p>

                                            <p x-show="row.errors.quantity"
                                                x-text="row.errors.quantity"
                                                class="mt-2 text-sm text-red-600"></p>
                                        </div>

                                        <div>
                                            <p class="font-medium text-sm text-gray-700">
                                                Harga Jual
                                            </p>

                                            <div class="mt-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm break-all"
                                                x-text="money(priceMinor(row))">
                                            </div>
                                        </div>

                                        <div>
                                            <p class="font-medium text-sm text-gray-700">
                                                Subtotal
                                            </p>

                                            <div class="mt-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm font-medium break-all"
                                                x-text="money(subtotal(row))">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </template>

                        </div>
                    </div>

                    <div class="pt-5 border-t border-gray-200">

                        <p class="text-sm text-gray-600">
                            Ketersediaan stok akan diperiksa kembali sebelum pesanan diselesaikan.
                        </p>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-4">

                            <div>
                                <p class="text-sm text-gray-500">
                                    Jumlah jenis barang:
                                    <span x-text="rows.length"></span>
                                </p>

                                <p class="mt-2 font-medium text-gray-700">
                                    Total Pemesanan
                                </p>

                                <p class="mt-1 text-2xl font-semibold text-gray-900 break-all"
                                    x-text="money(total())">
                                </p>

                                <p x-show="total() > 999999999999999999n"
                                    class="mt-2 text-sm text-red-600">
                                    Total pemesanan melebihi batas nominal.
                                </p>
                            </div>

                            <div class="flex items-center gap-3">

                                <a href="{{ route('catalog.index') }}"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Batal
                                </a>

                                <button type="submit"
                                    disabled
                                    x-bind:disabled="!canSubmit()"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed">

                                    <span x-show="!submitting">
                                        Buat Pesanan
                                    </span>

                                    <span x-show="submitting" x-cloak>
                                        Menyimpan...
                                    </span>

                                </button>

                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
