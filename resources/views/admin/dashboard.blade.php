<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Panel
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <a href="{{ route('admin.berita.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:bg-gray-50 transition">
                    <div class="text-sm text-gray-500">Total Berita</div>
                    <div class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_berita'] }}</div>
                    <div class="text-xs text-indigo-600 mt-2">{{ number_format($stats['total_views']) }} total views &rarr;</div>
                </a>

                <a href="{{ route('admin.users.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:bg-gray-50 transition">
                    <div class="text-sm text-gray-500">Total User</div>
                    <div class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_users'] }}</div>
                    <div class="text-xs text-indigo-600 mt-2">{{ $stats['total_admin'] }} admin &rarr;</div>
                </a>

                <a href="{{ route('admin.master-bahan.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:bg-gray-50 transition">
                    <div class="text-sm text-gray-500">Master Bahan</div>
                    <div class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_bahan'] }}</div>
                    <div class="text-xs text-indigo-600 mt-2">Kelola bahan &rarr;</div>
                </a>

                <a href="{{ route('admin.master-kategori.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-5 hover:bg-gray-50 transition">
                    <div class="text-sm text-gray-500">Master Kategori</div>
                    <div class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_kategori'] }}</div>
                    <div class="text-xs text-indigo-600 mt-2">Kelola kategori &rarr;</div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg text-gray-800">Berita Terbaru</h3>
                        <a href="{{ route('admin.berita.create') }}" class="text-sm text-indigo-600 hover:underline">+ Tambah Berita</a>
                    </div>
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left">Judul</th>
                                <th class="px-3 py-2 text-right">Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritaTerbaru as $b)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $b->judul }}</td>
                                    <td class="px-3 py-2 text-right">{{ number_format($b->views ?? 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-4 text-center text-gray-500">Belum ada berita.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg text-gray-800">User Terbaru</h3>
                        <a href="{{ route('admin.users.create') }}" class="text-sm text-indigo-600 hover:underline">+ Tambah User</a>
                    </div>
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left">Username</th>
                                <th class="px-3 py-2 text-left">Email</th>
                                <th class="px-3 py-2 text-center">Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($userTerbaru as $u)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $u->username }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $u->email }}</td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="px-2 py-0.5 rounded text-xs {{ $u->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $u->role ?? 'user' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-4 text-center text-gray-500">Belum ada user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
