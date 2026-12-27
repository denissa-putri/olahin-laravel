<x-admin-layout title="Admin Dashboard - Olahin">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Selamat Datang, Admin!</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau perkembangan komunitas kuliner Olahin dan kelola master data dari dapur hari ini.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-400 text-white flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">{{ $stats['total_admin'] }} Admin</span>
            </div>
            <div class="text-xs text-gray-500 font-medium">Total User</div>
            <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['total_users'] }}</div>
        </a>

        <a href="{{ route('admin.berita.index') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-[#FF8A00] text-white flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 002 2zM4 8h14M8 12h6M8 16h6"/></svg>
                </div>
                <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold">{{ number_format($stats['total_views']) }} views</span>
            </div>
            <div class="text-xs text-gray-500 font-medium">Total Berita</div>
            <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['total_berita'] }}</div>
        </a>

        <a href="{{ route('admin.master-bahan.index') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">Master</span>
            </div>
            <div class="text-xs text-gray-500 font-medium">Total Bahan</div>
            <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['total_bahan'] }}</div>
        </a>

        <a href="{{ route('admin.master-kategori.index') }}" class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-[#A45500] text-white flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold">Aktif</span>
            </div>
            <div class="text-xs text-gray-500 font-medium">Total Kategori</div>
            <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['total_kategori'] }}</div>
        </a>
    </div>

    <!-- Lower Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-gray-900">Berita Trending Terbaru</h2>
                    <a href="{{ route('admin.berita.index') }}" class="text-xs font-semibold text-amber-700 hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-[#FDF3E7] text-gray-700 text-xs">
                                <th class="py-3 px-4 text-left rounded-l-xl font-semibold">Judul</th>
                                <th class="py-3 px-4 text-right rounded-r-xl font-semibold">Views</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($beritaTerbaru as $b)
                                <tr class="hover:bg-orange-50/40">
                                    <td class="py-3.5 px-4 font-medium text-gray-800">{{ $b->judul }}</td>
                                    <td class="py-3.5 px-4 text-right font-semibold text-amber-700">{{ number_format($b->views ?? 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="py-6 text-center text-gray-400">Belum ada berita.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-gray-900">User Terbaru</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-amber-700 hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-[#FDF3E7] text-gray-700 text-xs">
                                <th class="py-3 px-4 text-left rounded-l-xl font-semibold">Username</th>
                                <th class="py-3 px-4 text-left font-semibold">Email</th>
                                <th class="py-3 px-4 text-center rounded-r-xl font-semibold">Role</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($userTerbaru as $u)
                                <tr class="hover:bg-orange-50/40">
                                    <td class="py-3.5 px-4 font-medium text-gray-800">{{ $u->username }}</td>
                                    <td class="py-3.5 px-4 text-gray-500">{{ $u->email }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $u->isAdmin() ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $u->role ?? 'user' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-center text-gray-400">Belum ada user.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Highlight Card -->
        <div class="bg-gradient-to-br from-[#A45500] to-[#7C3E00] text-white rounded-3xl p-7 shadow-md flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center mb-6">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
                <h3 class="text-xl font-bold leading-snug">Kelola Master Data Olahin</h3>
                <p class="text-xs text-orange-100/80 mt-3 leading-relaxed">
                    Pastikan daftar berita trending, pengguna, master kategori, dan master bahan selalu ter-update untuk seluruh pengguna.
                </p>
            </div>
            <div class="mt-8 space-y-2.5">
                <a href="{{ route('admin.berita.create') }}" class="block w-full bg-white text-[#7C3E00] font-bold py-3 px-4 rounded-full text-center text-xs hover:bg-orange-50 transition shadow">
                    + Tambah Berita Trending
                </a>
                <a href="{{ route('admin.master-bahan.index') }}" class="block w-full bg-white/15 text-white font-semibold py-2.5 px-4 rounded-full text-center text-xs hover:bg-white/25 transition">
                    Kelola Master Bahan
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
