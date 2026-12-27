<x-admin-layout title="Edit Kategori - Admin Olahin">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Edit Master Kategori</h1>
        <p class="text-xs text-gray-500 mt-1">Perbarui nama kategori</p>
    </div>

    <div class="max-w-xl bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <form method="POST" action="{{ route('admin.master-kategori.update', $item) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_kategori" class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Kategori</label>
                <input id="nama_kategori" name="nama_kategori" type="text" value="{{ old('nama_kategori', $item->nama_kategori) }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('nama_kategori')" class="mt-1" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-sm font-semibold shadow-md transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.master-kategori.index') }}" class="px-6 py-2.5 rounded-full border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
