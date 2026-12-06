<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Penjualan
        </h2>
    </x-slot>

    @php
        $productOptions = $products->map(fn ($product) => [
            'id' => (string) $product->id,
            'label' => $product->sku . ' - ' . $product->name,
            'price' => (string) $product->selling_price,
            'stock' => $product->stock,
        ])->values()->toArray();

        $oldItems = old('items', [
            [
                'product_id' => '',
                'quantity' => '1',
            ],
        ]);

        if (!is_array($oldItems) || count($oldItems) === 0) {
            $oldItems = [[]];
        }

        $initialRows = [];
        $rowId = 0;

        foreach (array_slice($oldItems, 0, 50, true) as $index => $item) {
            $item = is_array($item) ? $item : [];

            $initialRows[] = [
                'id' => $rowId++,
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
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Informasi Penjualan
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Catat penjualan barang untuk mengurangi stok secara otomatis.
                    </p>
                </div>

                <form method="POST"
                    action="{{ route('sales.store') }}"
                    class="p-6 space-y-6"

                    x-data="{
                        products: @js($productOptions),
                        rows: @js($initialRows),
                        nextId: @js(count($initialRows)),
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
                                product => product.id === String(row.product_id)
                            );
                        },

                        isDuplicate(row) {
                            if (!row.product_id) return false;

                            return this.rows.filter(
                                item => String(item.product_id) === String(row.product_id)
                            ).length > 1;
                        },

                        stockExceeded(row) {
                            const product = this.selectedProduct(row);

                            return product
                                ? Number(row.quantity) > Number(product.stock)
                                : false;
                        },

                        remainingStock(row) {
                            const product = this.selectedProduct(row);

                            return product
                                ? Number(product.stock) - Number(row.quantity || 0)
                                : 0;
                        },

                        priceMinor(row) {
                            const product = this.selectedProduct(row);

                            if (!product) return 0n;

                            const price = String(product.price);

                            if (!/^[0-9]{1,13}(\.[0-9]{1,2})?$/.test(price)) {
                                return 0n;
                            }

                            const parts = price.split('.');

                            return BigInt(parts[0]) * 100n
                                + BigInt((parts[1] ?? '').padEnd(2, '0'));
                        },

                        subtotalMinor(row) {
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

                        totalMinor() {
                            return this.rows.reduce(
                                (sum, row) => sum + this.subtotalMinor(row),
                                0n
                            );
                        },

                        formatMoney(value) {
                            const whole = (value / 100n)
                                .toLocaleString('id-ID');

                            const fraction = String(value % 100n)
                                .padStart(2, '0');

                            return 'Rp ' + whole + ',' + fraction;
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
                                        && !this.isDuplicate(row);
                                })
                                && this.totalMinor() <= 999999999999999999n;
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <x-input-label
                                for="customer_name"
                                value="Nama Pembeli"
                            />

                            <x-text-input
                                id="customer_name"
                                name="customer_name"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('customer_name')"
                                maxlength="150"
                                placeholder="Masukkan nama pembeli"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('customer_name')"
                                class="mt-2"
                            />
                        </div>

                        <div>
                            <x-input-label
                                for="sale_date"
                                value="Tanggal Penjualan"
                            />

                            <x-text-input
                                id="sale_date"
                                name="sale_date"
                                type="date"
                                class="mt-1 block w-full"
                                :value="old('sale_date', now('Asia/Jakarta')->toDateString())"
                                max="{{ now('Asia/Jakarta')->toDateString() }}"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('sale_date')"
                                class="mt-2"
                            />
                        </div>

                    </div>

                    <div class="pt-6 border-t border-gray-200">

                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">

                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    Detail Barang
                                </h3>

                                <p class="mt-1 text-sm text-gray-600">
                                    Pilih barang dan masukkan jumlah penjualan.
                                </p>
                            </div>

                            <button type="button"
                                x-on:click="addRow()"
                                x-bind:disabled="rows.length >= 50 || products.length === 0"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                Tambah Barang
                            </button>

                        </div>

                        @if ($products->isEmpty())
                            <div class="mb-4 px-4 py-3 border border-gray-200 rounded-md bg-gray-50 text-sm text-gray-600">
                                Tidak ada barang aktif dengan stok tersedia.
                            </div>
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
                                            class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                            Hapus
                                        </button>

                                    </div>

                                    <p x-show="row.errors.general"
                                        x-text="row.errors.general"
                                        class="mb-3 text-sm text-red-600">
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                                        <div>
                                            <label
                                                x-bind:for="'product_' + row.id"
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
                                                Stok saat ini:
                                                <span x-text="selectedProduct(row)?.stock ?? 0"></span>
                                            </p>

                                            <p x-show="isDuplicate(row)"
                                                class="mt-2 text-sm text-red-600">
                                                Barang sudah dipilih pada baris lain.
                                            </p>

                                            <p x-show="row.errors.product_id"
                                                x-text="row.errors.product_id"
                                                class="mt-2 text-sm text-red-600">
                                            </p>
                                        </div>

                                        <div>
                                            <label
                                                x-bind:for="'quantity_' + row.id"
                                                class="block font-medium text-sm text-gray-700">
                                                Jumlah
                                            </label>

                                            <input
                                                x-bind:id="'quantity_' + row.id"
                                                x-bind:name="'items[' + index + '][quantity]'"
                                                type="number"
                                                x-model="row.quantity"
                                                x-on:input="row.errors.quantity = ''"
                                                min="1"
                                                x-bind:max="Math.min(selectedProduct(row)?.stock ?? 1000000, 1000000)"
                                                step="1"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required
                                            />

                                            <p x-show="selectedProduct(row) && !stockExceeded(row)"
                                                class="mt-2 text-xs text-gray-500">
                                                Sisa stok:
                                                <span x-text="remainingStock(row)"></span>
                                            </p>

                                            <p x-show="stockExceeded(row)"
                                                class="mt-2 text-sm text-red-600">
                                                Stok barang tidak mencukupi.
                                            </p>

                                            <p x-show="row.errors.quantity"
                                                x-text="row.errors.quantity"
                                                class="mt-2 text-sm text-red-600">
                                            </p>
                                        </div>

                                        <div>
                                            <p class="block font-medium text-sm text-gray-700">
                                                Harga Jual (Rp)
                                            </p>

                                            <div
                                                class="mt-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm text-gray-700 break-all"
                                                x-text="formatMoney(priceMinor(row))">
                                            </div>

                                            <p class="mt-2 text-xs text-gray-500">
                                                Berdasarkan harga Master Barang.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="block font-medium text-sm text-gray-700">
                                                Subtotal
                                            </p>

                                            <div
                                                class="mt-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-md text-sm font-medium text-gray-900 break-all"
                                                x-text="formatMoney(subtotalMinor(row))">
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-5 border-t border-gray-200">

                        <div>
                            <p class="text-sm text-gray-600">
                                Jumlah jenis barang:
                                <span x-text="rows.length"></span>
                            </p>

                            <p class="mt-2 font-medium text-gray-700">
                                Total Penjualan
                            </p>

                            <p class="mt-1 text-2xl font-semibold text-gray-900 break-all"
                                x-text="formatMoney(totalMinor())">
                            </p>

                            <p x-show="totalMinor() > 999999999999999999n"
                                class="mt-2 text-sm text-red-600">
                                Total penjualan melebihi batas nominal.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">

                            <a href="{{ route('sales.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Batal
                            </a>

                            <button type="submit"
                                disabled
                                x-bind:disabled="!canSubmit()"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">

                                <span x-show="!submitting">
                                    Simpan Penjualan
                                </span>

                                <span x-show="submitting" x-cloak>
                                    Menyimpan...
                                </span>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
