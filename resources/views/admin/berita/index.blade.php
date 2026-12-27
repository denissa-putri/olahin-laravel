<x-admin-layout title="Kelola Berita Trending - Admin Olahin">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Kelola Berita Trending</h1>
            <p class="text-xs text-gray-500 mt-1">Berita yang ditambahkan di sini akan tampil di dashboard pengguna</p>
        </div>

        <a href="{{ route('admin.berita.create') }}"
           class="px-5 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-xs font-semibold shadow-md transition">
            + Tambah Berita
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-lg font-bold text-gray-900">Daftar Berita</h2>

            <form method="GET" action="{{ route('admin.berita.index') }}" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul berita..."
                       class="px-4 py-2 rounded-full border border-gray-300 text-xs focus:ring-2 focus:ring-[#FF8A00] focus:outline-none" />
                <button type="submit" class="px-4 py-2 bg-[#053D29] text-white rounded-full text-xs font-semibold">Cari</button>
                @if($q !== '')
                    <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 border border-gray-300 rounded-full text-xs text-gray-600">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-[#FDF3E7] text-gray-700 text-xs">
                        <th class="py-3 px-4 text-left rounded-l-xl font-semibold">Gambar</th>
                        <th class="py-3 px-4 text-left font-semibold">Judul &amp; Link</th>
                        <th class="py-3 px-4 text-center font-semibold">Views</th>
                        <th class="py-3 px-4 text-right rounded-r-xl font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($items as $it)
                        <tr class="hover:bg-orange-50/40">
                            <td class="py-3.5 px-4">
                                @if($it->gambar_url)
                                    <img src="{{ $it->gambar_url }}" alt="" class="w-16 h-12 rounded-xl object-cover bg-gray-100">
                                @else
                                    <div class="w-16 h-12 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-[10px] font-semibold">No Img</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-gray-900">{{ $it->judul }}</div>
                                <a href="{{ $it->link_tujuan }}" target="_blank" rel="noopener" class="text-[#FF8A00] hover:underline break-all">
                                    {{ $it->link_tujuan }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold">{{ number_format($it->views ?? 0) }}</td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.berita.edit', $it) }}" class="text-amber-700 font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.berita.destroy', $it) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-400">Belum ada berita trending.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $items->links() }}
        </div>
    </div>
</x-admin-layout>
