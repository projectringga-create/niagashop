<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div role="status" class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @error('user')
                <div role="alert" class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <div class="bg-white border border-gray-200 sm:rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Pengguna
                            </h3>

                            <p class="mt-1 text-sm text-gray-600">
                                Kelola akun pengguna NiagaShop.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm text-gray-500">
                                {{ $users->total() }} pengguna
                            </span>

                            @can('manage roles')
                                <a href="{{ route('users.create') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                    Tambah Pengguna
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <form method="GET" action="{{ route('users.index') }}"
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
                                placeholder="Cari nama atau email..."
                            />

                            <x-input-error
                                :messages="$errors->get('search')"
                                class="mt-2"
                            />
                        </div>

                        <div class="w-full sm:w-48">
                            <x-input-label for="role" value="Role" />

                            <select
                                id="role"
                                name="role"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="">Semua Role</option>

                                @foreach ($roles as $roleOption)
                                    <option
                                        value="{{ $roleOption }}"
                                        @selected($role === $roleOption)
                                    >
                                        {{ ucfirst($roleOption) }}
                                    </option>
                                @endforeach
                            </select>

                            <x-input-error
                                :messages="$errors->get('role')"
                                class="mt-2"
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                            >
                                Cari
                            </button>

                            <a href="{{ route('users.index') }}"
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
                                <th class="px-6 py-3 font-medium">Nama</th>
                                <th class="px-6 py-3 font-medium">Email</th>
                                <th class="px-6 py-3 font-medium">Role</th>
                                <th class="px-6 py-3 font-medium">Tanggal Daftar</th>

                                @can('manage roles')
                                    <th class="px-6 py-3 font-medium">Aksi</th>
                                @endcan
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $users->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700 capitalize">
                                        {{ $user->getRoleNames()->implode(', ') ?: 'Tidak ada role' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                        {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    @can('manage roles')
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2">

                                                <a href="{{ route('users.edit', $user) }}"
                                                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                                    Edit
                                                </a>

                                                @if (Auth::id() !== $user->id)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('users.destroy', $user) }}"
                                                        x-data
                                                        x-on:submit.prevent="if (window.confirm('Apakah Anda yakin ingin menghapus pengguna ini? Data yang dihapus tidak dapat dikembalikan.')) $el.submit()"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                                        >
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-gray-400">
                                                        Akun Anda
                                                    </span>
                                                @endif

                                            </div>
                                        </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->can('manage roles') ? 6 : 5 }}"
                                        class="px-6 py-8 text-center text-gray-500">

                                        @if ($search !== '' || $role !== '')
                                            Tidak ada pengguna yang sesuai dengan pencarian.
                                        @else
                                            Belum ada pengguna.
                                        @endif

                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
