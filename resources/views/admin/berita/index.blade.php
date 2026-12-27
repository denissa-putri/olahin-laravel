<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - Kelola Berita
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                    + Tambah Berita
                </a>

                <form method="GET" action="{{ route('admin.berita.index') }}" class="flex items-center gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul berita..."
                           class="border-gray-300 rounded-md shadow-sm text-sm" />
                    <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Cari</button>
                    @if($q !== '')
                        <a href="{{ route('admin.berita.index') }}" class="px-3 py-2 border rounded text-sm text-gray-600">Reset</a>
                    @endif
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Judul</th>
                            <th class="px-4 py-3 text-left">Link Tujuan</th>
                            <th class="px-4 py-3 text-center">Views</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                            <tr class="border-t">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-800">{{ $it->judul }}</div>
                                    @if($it->gambar_url)
                                        <div class="text-xs text-gray-500 truncate max-w-md">{{ $it->gambar_url }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ $it->link_tujuan }}" target="_blank" rel="noopener" class="text-indigo-600 hover:underline break-all">
                                        {{ $it->link_tujuan }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-center">{{ number_format($it->views ?? 0) }}</td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('admin.berita.edit', $it) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.berita.destroy', $it) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
