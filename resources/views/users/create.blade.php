<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Pengguna
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Informasi Pengguna
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Lengkapi informasi akun dan tentukan role pengguna.
                    </p>
                </div>

                <form method="POST" action="{{ route('users.store') }}"
                    class="p-6 space-y-6">

                    @csrf

                    <div>
                        <x-input-label for="name" value="Nama Lengkap" />

                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            :value="old('name')"
                            maxlength="255"
                            required
                            autofocus
                            autocomplete="off"
                            placeholder="Masukkan nama lengkap"
                        />

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2"
                        />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />

                        <x-text-input
                            id="email"
                            name="email"
                            type="email"
                            class="mt-1 block w-full"
                            :value="old('email')"
                            maxlength="255"
                            required
                            autocomplete="off"
                            placeholder="nama@example.com"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    <div>
                        <x-input-label for="role" value="Role" />

                        <select
                            id="role"
                            name="role"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option value="">Pilih role</option>

                            @foreach ($roles as $role)
                                <option
                                    value="{{ $role }}"
                                    @selected(old('role') === $role)
                                >
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>

                        <x-input-error
                            :messages="$errors->get('role')"
                            class="mt-2"
                        />
                    </div>

                    <div>
                        <x-input-label for="password" value="Password" />

                        <x-text-input
                            id="password"
                            name="password"
                            type="password"
                            class="mt-1 block w-full"
                            minlength="12"
                            required
                            autocomplete="new-password"
                        />

                        <p class="mt-2 text-sm text-gray-500">
                            Gunakan minimal 12 karakter dan maksimal 72 byte.
                        </p>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    <div>
                        <x-input-label
                            for="password_confirmation"
                            value="Konfirmasi Password"
                        />

                        <x-text-input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="mt-1 block w-full"
                            required
                            autocomplete="new-password"
                        />

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-200">
                        <a href="{{ route('users.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Simpan Pengguna
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
