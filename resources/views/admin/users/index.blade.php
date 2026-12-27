<x-admin-layout title="Kelola User - Admin Olahin">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Kelola User</h1>
            <p class="text-xs text-gray-500 mt-1">Kelola akun pengguna dan hak akses admin Olahin</p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="px-5 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-xs font-semibold shadow-md transition">
            + Tambah User
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-lg font-bold text-gray-900">Daftar User</h2>

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari username / email..."
                       class="px-4 py-2 rounded-full border border-gray-300 text-xs focus:ring-2 focus:ring-[#FF8A00] focus:outline-none" />
                <select name="role" class="px-4 py-2 rounded-full border border-gray-300 text-xs focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="user" @selected($role === 'user')>User</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-[#053D29] text-white rounded-full text-xs font-semibold">Filter</button>
                @if($q !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 rounded-full text-xs text-gray-600">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-[#FDF3E7] text-gray-700 text-xs">
                        <th class="py-3 px-4 text-left rounded-l-xl font-semibold">Username</th>
                        <th class="py-3 px-4 text-left font-semibold">Email</th>
                        <th class="py-3 px-4 text-left font-semibold">Kategori Mhs</th>
                        <th class="py-3 px-4 text-center font-semibold">Role</th>
                        <th class="py-3 px-4 text-right rounded-r-xl font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($items as $it)
                        <tr class="hover:bg-orange-50/40">
                            <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $it->username }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $it->email }}</td>
                            <td class="py-3.5 px-4 text-gray-500">{{ $it->kategori_mhs ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $it->isAdmin() ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $it->role ?? 'user' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $it) }}" class="text-amber-700 font-semibold hover:underline">Edit</a>
                                @if($it->id_user !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $it) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">Belum ada user.</td>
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
