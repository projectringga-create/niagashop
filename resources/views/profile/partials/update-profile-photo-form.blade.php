<section>
    <header class="px-6 py-5 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">
            Foto Profil
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Kelola foto profil akun Anda.
        </p>
    </header>

    <div class="p-6 space-y-6">

        <div class="flex items-center gap-4">
            <x-profile-avatar
                :user="$user"
                class="h-20 w-20 text-2xl"
            />

            <div>
                <p class="font-medium text-gray-900">
                    {{ $user->name }}
                </p>

                <p class="mt-1 text-sm text-gray-600 capitalize">
                    {{ $user->getRoleNames()->implode(', ') }}
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $user->profile_photo
                        ? 'Foto profil saat ini.'
                        : 'Belum ada foto profil.' }}
                </p>
            </div>
        </div>

        <form method="POST"
            action="{{ route('profile.photo.update') }}"
            enctype="multipart/form-data"
            class="space-y-6">

            @csrf
            @method('PATCH')

            <div>
                <x-input-label
                    for="profile_photo"
                    value="Foto Profil Baru"
                />

                <input
                    id="profile_photo"
                    name="profile_photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                    required
                />

                <p class="mt-2 text-sm text-gray-500">
                    Format JPG, JPEG, PNG, atau WebP.
                    Maksimal 2 MB dan 2.000 x 2.000 piksel.
                </p>

                <x-input-error
                    :messages="$errors->getBag('profilePhoto')->get('profile_photo')"
                    class="mt-2"
                />
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ $user->profile_photo
                        ? 'Ganti Foto'
                        : 'Simpan Foto' }}
                </button>
            </div>

        </form>

        @if ($user->profile_photo)
            <div class="pt-5 border-t border-gray-200">
                <form
                    method="POST"
                    action="{{ route('profile.photo.destroy') }}"
                    x-data
                    x-on:submit.prevent="if (window.confirm('Apakah Anda yakin ingin menghapus foto profil?')) $el.submit()"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    >
                        Hapus Foto
                    </button>
                </form>
            </div>
        @endif

    </div>
</section>
