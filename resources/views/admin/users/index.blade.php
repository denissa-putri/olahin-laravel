<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - Kelola User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                    + Tambah User
                </a>

                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari username / email..."
                           class="border-gray-300 rounded-md shadow-sm text-sm" />
                    <select name="role" class="border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua Role</option>
                        <option value="admin" @selected($role === 'admin')>Admin</option>
                        <option value="user" @selected($role === 'user')>User</option>
                    </select>
                    <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Filter</button>
                    @if($q !== '' || $role !== '')
                        <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border rounded text-sm text-gray-600">Reset</a>
                    @endif
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Username</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Kategori Mhs</th>
                            <th class="px-4 py-3 text-center">Role</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $it->username }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $it->email }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $it->kategori_mhs ?: '-' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs {{ $it->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $it->role ?? 'user' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('admin.users.edit', $it) }}" class="text-blue-600 hover:underline">Edit</a>
                                    @if($it->id_user !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $it) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada user.</td>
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
