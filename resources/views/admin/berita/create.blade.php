<x-admin-layout title="Tambah Berita - Admin Olahin">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Tambah Berita Trending</h1>
        <p class="text-xs text-gray-500 mt-1">Tambahkan berita baru untuk ditampilkan di Olahin</p>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <form method="POST" action="{{ route('admin.berita.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="judul" class="block text-xs font-semibold text-gray-700 mb-1.5">Judul Berita</label>
                <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required autofocus
                       placeholder="Contoh: Harga cabai turun minggu ini"
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('judul')" class="mt-1" />
            </div>

            <div>
                <label for="link_tujuan" class="block text-xs font-semibold text-gray-700 mb-1.5">Link Tujuan</label>
                <input id="link_tujuan" name="link_tujuan" type="text" value="{{ old('link_tujuan') }}" required
                       placeholder="https://contoh.com/berita-lengkap"
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('link_tujuan')" class="mt-1" />
            </div>

            <div>
                <label for="gambar_url" class="block text-xs font-semibold text-gray-700 mb-1.5">URL Gambar <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input id="gambar_url" name="gambar_url" type="text" value="{{ old('gambar_url') }}"
                       placeholder="https://contoh.com/gambar.jpg"
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('gambar_url')" class="mt-1" />
            </div>

            <div>
                <label for="views" class="block text-xs font-semibold text-gray-700 mb-1.5">Views</label>
                <input id="views" name="views" type="number" min="0" value="{{ old('views', 0) }}"
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('views')" class="mt-1" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-sm font-semibold shadow-md transition">
                    Simpan Berita
                </button>
                <a href="{{ route('admin.berita.index') }}" class="px-6 py-2.5 rounded-full border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
