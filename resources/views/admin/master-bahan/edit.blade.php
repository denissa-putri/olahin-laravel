<x-admin-layout title="Edit Master Bahan - Admin Olahin">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Edit Master Bahan</h1>
        <p class="text-xs text-gray-500 mt-1">Perbarui detail bahan makanan</p>
    </div>

    <div class="max-w-xl bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <form method="POST" action="{{ route('admin.master-bahan.update', $item) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="id_kategori" class="block text-xs font-semibold text-gray-700 mb-1.5">Kategori</label>
                <select id="id_kategori" name="id_kategori" required
                        class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                    @foreach($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $item->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('id_kategori')" class="mt-1" />
            </div>

            <div>
                <label for="nama_bahan" class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Bahan</label>
                <input id="nama_bahan" name="nama_bahan" type="text" value="{{ old('nama_bahan', $item->nama_bahan) }}" required
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('nama_bahan')" class="mt-1" />
            </div>

            <div>
                <label for="satuan_terkecil" class="block text-xs font-semibold text-gray-700 mb-1.5">Satuan Terkecil</label>
                <input id="satuan_terkecil" name="satuan_terkecil" type="text" value="{{ old('satuan_terkecil', $item->satuan_terkecil) }}" required
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('satuan_terkecil')" class="mt-1" />
            </div>

            <div>
                <label for="harga_estimasi" class="block text-xs font-semibold text-gray-700 mb-1.5">Harga Estimasi (Rp)</label>
                <input id="harga_estimasi" name="harga_estimasi" type="number" min="0" value="{{ old('harga_estimasi', $item->harga_estimasi) }}" required
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('harga_estimasi')" class="mt-1" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-sm font-semibold shadow-md transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.master-bahan.index') }}" class="px-6 py-2.5 rounded-full border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
