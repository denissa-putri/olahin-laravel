<div class="mb-6 bg-white shadow-sm sm:rounded-lg p-3 flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.dashboard') }}"
       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Dashboard Admin
    </a>
    <a href="{{ route('admin.berita.index') }}"
       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.berita.*') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Kelola Berita
    </a>
    <a href="{{ route('admin.users.index') }}"
       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Kelola User
    </a>
    <a href="{{ route('admin.master-bahan.index') }}"
       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.master-bahan.*') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Master Bahan
    </a>
    <a href="{{ route('admin.master-kategori.index') }}"
       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.master-kategori.*') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Kategori
    </a>
</div>

@if(session('ok'))
    <div class="mb-4 p-3 bg-green-100 border border-green-200 text-green-800 rounded-md text-sm">
        {{ session('ok') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-3 bg-red-100 border border-red-200 text-red-800 rounded-md text-sm">
        {{ session('error') }}
    </div>
@endif
