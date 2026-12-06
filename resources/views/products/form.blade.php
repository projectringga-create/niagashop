<form method="POST"
    action="{{ $product ? route('products.update', $product) : route('products.store') }}"
    enctype="multipart/form-data"
    class="p-6 space-y-6">

    @csrf

    @if ($product)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <x-input-label for="sku" value="Kode Barang (SKU)" />

            <x-text-input
                id="sku"
                name="sku"
                type="text"
                class="mt-1 block w-full"
                :value="old('sku', $product?->sku)"
                maxlength="50"
                pattern="[A-Za-z0-9_\-]+"
                required
                autofocus
                placeholder="Masukkan kode barang"
            />

            <p class="mt-2 text-sm text-gray-500">
                Gunakan huruf, angka, tanda hubung, atau garis bawah.
            </p>

            <x-input-error
                :messages="$errors->get('sku')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label for="category_id" value="Kategori Barang" />

            <select
                id="category_id"
                name="category_id"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required
            >
                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $product?->category_id) === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <x-input-error
                :messages="$errors->get('category_id')"
                class="mt-2"
            />
        </div>

    </div>

    <div>
        <x-input-label for="name" value="Nama Barang" />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $product?->name)"
            maxlength="150"
            required
            placeholder="Masukkan nama barang"
        />

        <x-input-error
            :messages="$errors->get('name')"
            class="mt-2"
        />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi Barang" />

        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="2000"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >{{ old('description', $product?->description) }}</textarea>

        <p class="mt-2 text-sm text-gray-500">
            Maksimal 2.000 karakter.
        </p>

        <x-input-error
            :messages="$errors->get('description')"
            class="mt-2"
        />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <x-input-label for="purchase_price" value="Harga Beli (Rp)" />

            <x-text-input
                id="purchase_price"
                name="purchase_price"
                type="number"
                class="mt-1 block w-full"
                :value="old('purchase_price', $product?->purchase_price)"
                min="0"
                max="9999999999999.99"
                step="0.01"
                required
                placeholder="Masukkan harga beli"
            />

            <x-input-error
                :messages="$errors->get('purchase_price')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label for="selling_price" value="Harga Jual (Rp)" />

            <x-text-input
                id="selling_price"
                name="selling_price"
                type="number"
                class="mt-1 block w-full"
                :value="old('selling_price', $product?->selling_price)"
                min="0"
                max="9999999999999.99"
                step="0.01"
                required
                placeholder="Masukkan harga jual"
            />

            <x-input-error
                :messages="$errors->get('selling_price')"
                class="mt-2"
            />
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            @if ($product)
                <x-input-label for="current_stock" value="Stok Saat Ini" />

                <x-text-input
                    id="current_stock"
                    type="number"
                    class="mt-1 block w-full bg-gray-100"
                    :value="$product->stock"
                    readonly
                />

                <p class="mt-2 text-sm text-gray-500">
                    Perubahan stok dilakukan melalui transaksi.
                </p>
            @else
                <x-input-label for="stock" value="Stok Awal" />

                <x-text-input
                    id="stock"
                    name="stock"
                    type="number"
                    class="mt-1 block w-full"
                    :value="old('stock', 0)"
                    min="0"
                    max="2147483647"
                    step="1"
                    required
                />
            @endif

            <x-input-error
                :messages="$errors->get('stock')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label for="is_active" value="Status Barang" />

            <select
                id="is_active"
                name="is_active"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required
            >
                <option
                    value="1"
                    @selected((string) old('is_active', $product ? (int) $product->is_active : 1) === '1')
                >
                    Aktif
                </option>

                <option
                    value="0"
                    @selected((string) old('is_active', $product ? (int) $product->is_active : 1) === '0')
                >
                    Nonaktif
                </option>
            </select>

            <x-input-error
                :messages="$errors->get('is_active')"
                class="mt-2"
            />
        </div>

    </div>

    <div>
        <x-input-label for="image" value="Gambar Barang" />

        @if ($product && $product->image)
            <div class="mt-3 mb-4">
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-32 h-32 object-cover rounded-md border border-gray-200"
                />

                <p class="mt-2 text-sm text-gray-500">
                    Gambar saat ini
                </p>
            </div>
        @endif

        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
        />

        <p class="mt-2 text-sm text-gray-500">
            Format JPG, JPEG, PNG, atau WebP.
            Maksimal 2 MB dan 4.000 x 4.000 piksel.
        </p>

        @if ($product)
            <p class="mt-2 text-sm text-gray-500">
                Kosongkan apabila tidak ingin mengganti gambar.
            </p>
        @endif

        <x-input-error
            :messages="$errors->get('image')"
            class="mt-2"
        />
    </div>

    <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-200">
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
            Batal
        </a>

        <button type="submit"
            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
            {{ $product ? 'Simpan Perubahan' : 'Simpan Barang' }}
        </button>
    </div>

</form>
