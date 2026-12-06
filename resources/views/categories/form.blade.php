<form method="POST"
    action="{{ $category ? route('categories.update', $category) : route('categories.store') }}"
    class="p-6 space-y-6">

    @csrf

    @if ($category)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="name" value="Nama Kategori" />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $category?->name)"
            maxlength="100"
            required
            autofocus
            placeholder="Masukkan nama kategori"
        />

        <x-input-error
            :messages="$errors->get('name')"
            class="mt-2"
        />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi" />

        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="1000"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            placeholder="Masukkan deskripsi kategori (opsional)"
        >{{ old('description', $category?->description) }}</textarea>

        <p class="mt-2 text-sm text-gray-500">
            Maksimal 1.000 karakter.
        </p>

        <x-input-error
            :messages="$errors->get('description')"
            class="mt-2"
        />
    </div>

    <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-200">
        <a href="{{ route('categories.index') }}"
            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
            Batal
        </a>

        <button type="submit"
            class="inline-flex items-center px-4 py-2 bg-gray-900 rounded-md text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
            {{ $category ? 'Simpan Perubahan' : 'Simpan Kategori' }}
        </button>
    </div>

</form>
