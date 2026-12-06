<section>
    <header class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Informasi Profil
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Perbarui nama dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification"
        method="POST"
        action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST"
        action="{{ route('profile.update') }}"
        class="p-6 space-y-6">

        @csrf
        @method('PATCH')

        <div>
            <x-input-label for="name" value="Nama Lengkap" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                maxlength="255"
                required
                autocomplete="name"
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
                :value="old('email', $user->email)"
                maxlength="255"
                required
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-600">
                        Alamat email Anda belum terverifikasi.

                        <button
                            type="submit"
                            form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-5 border-t border-gray-200">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                Simpan Perubahan
            </button>
        </div>

    </form>
</section>
