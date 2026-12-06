<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @php
                $successMessage = match (session('status')) {
                    'profile-photo-updated' => 'Foto profil berhasil disimpan.',
                    'profile-photo-deleted' => 'Foto profil berhasil dihapus.',
                    'profile-updated' => 'Informasi profil berhasil diperbarui.',
                    'password-updated' => 'Password berhasil diperbarui.',
                    'verification-link-sent' => 'Link verifikasi baru berhasil dikirim.',
                    default => null,
                };
            @endphp

            @if ($successMessage)
                <div role="status"
                    class="px-4 py-3 bg-green-50 border border-green-200 rounded-md text-sm text-green-800">
                    {{ $successMessage }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg">
                @include('profile.partials.update-profile-photo-form')
            </div>

            <div class="bg-white border border-gray-200 rounded-lg">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white border border-gray-200 rounded-lg">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white border border-gray-200 rounded-lg">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>
