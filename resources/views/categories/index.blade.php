<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div role="status" class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @error('category')
                <div role="alert" class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="bg-white border border-gray-200 sm:rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Kategori
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Kelola kategori barang NiagaShop.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm text-gray-500">
                                {{ $categories->total() }} kategori
                            </span>

                            @can('create products')
                                <a href="{{ route('categories.create') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                    Tambah Kategori
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <form method="GET"
                        action="{{ route('categories.index') }}"
                        class="flex flex-col sm:flex-row sm:items-end gap-3">

                        <div class="flex-1">
                            <x-input-label for="search" value="Pencarian" />

                            <x-text-input
                                id="search"
                                name="search"
                                type="search"
                                class="mt-1 block w-full"
                                :value="$search"
                                maxlength="100"
                                placeholder="Cari nama atau deskripsi kategori..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                Cari
                            </button>

                            <a href="{{ route('categories.index') }}"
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
                                <th class="px-6 py-3 font-medium">Nama Kategori</th>
                                <th class="px-6 py-3 font-medium">Deskripsi</th>
                                <th class="px-6 py-3 font-medium">Tanggal Dibuat</th>
                                <th class="px-6 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $categories->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $category->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 break-words">
                                        {{ $category->description ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        {{ $category->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">

                                            @can('edit products')
                                                <a href="{{ route('categories.edit', $category) }}"
                                                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                                    Edit
                                                </a>
                                            @endcan

                                            @role('administrator')
                                                @can('delete products')
                                                    <form
                                                        method="POST"
                                                        action="{{ route('categories.destroy', $category) }}"
                                                        x-data
                                                        x-on:submit.prevent="if (window.confirm('Apakah Anda yakin ingin menghapus kategori ini?')) $el.submit()"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endcan
                                            @endrole

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        @if ($search !== '')
                                            Tidak ada kategori yang sesuai dengan pencarian.
                                        @else
                                            Belum ada kategori barang.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $categories->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
