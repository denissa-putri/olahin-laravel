<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin - Olahin' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FCF6EE] min-h-screen flex text-gray-800 antialiased">

    <aside class="w-64 bg-[#053D29] text-white min-h-screen flex flex-col justify-between shrink-0">
        <div class="p-6">
            <div class="mb-8 px-2">
                <div class="text-2xl font-black tracking-tight text-white">Olahin.</div>
                <div class="text-[10px] tracking-[0.18em] text-emerald-300/70 font-semibold mt-0.5 uppercase">Admin Management</div>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-full text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#FF8A00] text-white font-semibold shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.berita.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-full text-sm transition {{ request()->routeIs('admin.berita.*') ? 'bg-[#FF8A00] text-white font-semibold shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 002 2zM4 8h14M8 12h6M8 16h6"/></svg>
                    <span>Berita Trending</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-full text-sm transition {{ request()->routeIs('admin.users.*') ? 'bg-[#FF8A00] text-white font-semibold shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Kelola User</span>
                </a>

                <a href="{{ route('admin.master-bahan.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-full text-sm transition {{ request()->routeIs('admin.master-bahan.*') ? 'bg-[#FF8A00] text-white font-semibold shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Master Bahan</span>
                </a>

                <a href="{{ route('admin.master-kategori.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-full text-sm transition {{ request()->routeIs('admin.master-kategori.*') ? 'bg-[#FF8A00] text-white font-semibold shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Master Kategori</span>
                </a>
            </nav>

            <div class="mt-8 pt-6 border-t border-white/10">
                <div class="text-[10px] tracking-[0.18em] text-emerald-300/60 font-semibold uppercase px-4 mb-2">Aplikasi User</div>
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-full text-xs text-emerald-100/80 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Beranda User</span>
                </a>
            </div>
        </div>

        <div class="p-5 border-t border-white/10 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-full bg-emerald-200 text-[#053D29] flex items-center justify-center font-bold text-sm uppercase">
                    {{ substr(Auth::user()->username ?? 'A', 0, 1) }}
                </div>
                <div>
                    <div class="text-xs font-bold text-white">{{ Auth::user()->username ?? 'Admin' }}</div>
                    <div class="text-[10px] text-emerald-300/70">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout" class="text-emerald-200/70 hover:text-white text-xs">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8 lg:p-10 relative overflow-y-auto">
        <div class="max-w-6xl mx-auto space-y-6">
            @if(session('ok'))
                <div class="p-4 rounded-2xl text-sm font-medium bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-sm">
                    {{ session('ok') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl text-sm font-medium bg-red-100 text-red-800 border border-red-200 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>
</body>
</html>
