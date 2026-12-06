<section>
    <header class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Ubah Password
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Gunakan password yang kuat dan unik untuk menjaga keamanan akun.
        </p>
    </header>

    <form method="POST"
        action="{{ route('password.update') }}"
        class="p-6 space-y-6">

        @csrf
        @method('PUT')

        <div>
            <x-input-label
                for="update_password_current_password"
                value="Password Saat Ini"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password"
                value="Password Baru"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        <div>
            <x-input-label
                for="update_password_password_confirmation"
                value="Konfirmasi Password Baru"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                required
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <div class="flex items-center gap-3 pt-5 border-t border-gray-200">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                Simpan Password
            </button>
        </div>

    </form>
</section>
