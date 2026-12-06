<section>
    <header class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Hapus Akun
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Penghapusan akun secara permanen.
        </p>
    </header>

    <div class="p-6 space-y-6">
        <p class="text-sm text-gray-600">
            Setelah akun dihapus, Anda tidak dapat lagi menggunakan
            akun tersebut untuk mengakses NiagaShop.
            Pastikan Anda telah menyimpan informasi yang diperlukan
            sebelum melanjutkan.
        </p>

        <button
            type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            Hapus Akun
        </button>
    </div>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable>

        <form method="POST"
            action="{{ route('profile.destroy') }}"
            class="p-6 space-y-6">

            @csrf
            @method('DELETE')

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Konfirmasi Penghapusan Akun
                </h3>

                <p class="mt-2 text-sm text-gray-600">
                    Apakah Anda yakin ingin menghapus akun?
                    Tindakan ini tidak dapat dibatalkan.
                    Masukkan password untuk mengonfirmasi penghapusan.
                </p>
            </div>

            <div>
                <x-input-label
                    for="delete_account_password"
                    value="Password"
                />

                <x-text-input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan password saat ini"
                    autocomplete="current-password"
                    required
                />

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-200">

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </button>

                <button
                    type="submit"
                    class="inline-flex items-center px-4 py-2 bg-red-600 rounded-md text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    Hapus Akun
                </button>

            </div>
        </form>
    </x-modal>
</section>
