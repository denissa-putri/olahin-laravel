<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - Master Bahan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <a href="{{ route('admin.master-bahan.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                    + Tambah Bahan
                </a>

                <form method="GET" action="{{ route('admin.master-bahan.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama bahan..."
                           class="border-gray-300 rounded-md shadow-sm text-sm" />
                    <select name="kategori" class="border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id_kategori }}" @selected((string)$kategoriId === (string)$k->id_kategori)>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Filter</button>
                    @if($q !== '' || $kategoriId !== '')
                        <a href="{{ route('admin.master-bahan.index') }}" class="px-3 py-2 border rounded text-sm text-gray-600">Reset</a>
                    @endif
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama Bahan</th>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-center">Satuan</th>
                            <th class="px-4 py-3 text-right">Harga Estimasi</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $it->nama_bahan }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $it->kategori->nama_kategori ?? '-' }}</td>
                                <td class="px-4 py-3 text-center">{{ $it->satuan_terkecil }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($it->harga_estimasi, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('admin.master-bahan.edit', $it) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.master-bahan.destroy', $it) }}" method="POST" class="inline" onsubmit="return confirm('Hapus bahan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada master bahan.</td>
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
