<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div role="status" class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @error('product')
                <div role="alert" class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="bg-white border border-gray-200 sm:rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Barang
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Kelola informasi barang, harga, stok, dan gambar produk.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm text-gray-500">
                                {{ $products->total() }} barang
                            </span>

                            @can('create products')
                                <a href="{{ route('products.create') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                    Tambah Barang
                                </a>
                            @endcan
                        </div>

                    </div>
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <form method="GET"
                        action="{{ route('products.index') }}"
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
                                placeholder="Cari nama atau SKU..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="w-full lg:w-48">
                            <x-input-label for="category_id" value="Kategori" />

                            <select
                                id="category_id"
                                name="category_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">Semua Kategori</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected((string) $categoryId === (string) $category->id)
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

                        <div class="w-full lg:w-40">
                            <x-input-label for="status" value="Status" />

                            <select
                                id="status"
                                name="status"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">Semua Status</option>

                                <option value="active"
                                    @selected($status === 'active')>
                                    Aktif
                                </option>

                                <option value="inactive"
                                    @selected($status === 'inactive')>
                                    Nonaktif
                                </option>
                            </select>

                            <x-input-error
                                :messages="$errors->get('status')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                Cari
                            </button>

                            <a href="{{ route('products.index') }}"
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
                                <th class="px-6 py-3 font-medium">Gambar</th>
                                <th class="px-6 py-3 font-medium">Barang</th>
                                <th class="px-6 py-3 font-medium">Kategori</th>
                                <th class="px-6 py-3 font-medium whitespace-nowrap">Harga Beli</th>
                                <th class="px-6 py-3 font-medium whitespace-nowrap">Harga Jual</th>
                                <th class="px-6 py-3 font-medium">Stok</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $products->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($product->image)
                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                                class="w-12 h-12 rounded-md border border-gray-200 object-cover"
                                            />
                                        @else
                                            <div class="w-12 h-12 rounded-md bg-gray-100 flex items-center justify-center text-xs text-gray-500">
                                                N/A
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">
                                            {{ $product->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $product->sku }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $product->category->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        Rp {{ number_format($product->purchase_price, 2, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-900 whitespace-nowrap">
                                        Rp {{ number_format($product->selling_price, 2, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ number_format($product->stock, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($product->is_active)
                                            <span class="inline-flex px-2 py-1 rounded-md bg-green-50 text-green-700 text-xs">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 rounded-md bg-gray-100 text-gray-600 text-xs">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">

                                            @can('edit products')
                                                <a href="{{ route('products.edit', $product) }}"
                                                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                                    Edit
                                                </a>
                                            @endcan

                                            @role('administrator')
                                                @can('delete products')
                                                    @if ($product->stock === 0 && !$product->purchase_details_exists && !$product->sale_details_exists && !$product->order_details_exists)

                                                        <form
                                                            method="POST"
                                                            action="{{ route('products.destroy', $product) }}"
                                                            x-data
                                                            x-on:submit.prevent="if (window.confirm('Apakah Anda yakin ingin menghapus barang ini? Data yang dihapus tidak dapat dikembalikan.')) $el.submit()"
                                                        >
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                                                Hapus
                                                            </button>
                                                        </form>

                                                    @else

                                                        <button
                                                            type="button"
                                                            disabled
                                                            title="{{ $product->stock > 0
                                                                ? 'Barang masih memiliki stok'
                                                                : 'Barang memiliki riwayat pembelian, penjualan, atau pemesanan' }}"
                                                            aria-label="{{ $product->stock > 0
                                                                ? 'Hapus tidak tersedia karena barang masih memiliki stok'
                                                                : 'Hapus tidak tersedia karena Barang memiliki riwayat pembelian, penjualan, atau pemesanan' }}"
                                                            class="inline-flex items-center px-3 py-1.5 border border-gray-200 rounded-md text-sm font-medium text-gray-400 bg-gray-50 cursor-not-allowed">
                                                            Hapus
                                                        </button>

                                                    @endif
                                                @endcan
                                            @endrole

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-gray-500">

                                        @if ($search !== '' || $categoryId !== '' || $status !== '')
                                            Tidak ada barang yang sesuai dengan pencarian.
                                        @else
                                            Belum ada data barang.
                                        @endif

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($products->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $products->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
