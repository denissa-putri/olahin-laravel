<x-admin-layout title="Edit User - Admin Olahin">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Edit User</h1>
        <p class="text-xs text-gray-500 mt-1">Perbarui profil, password, atau role pengguna</p>
    </div>

    <div class="max-w-2xl bg-white rounded-3xl p-6 shadow-sm border border-orange-50/70">
        <form method="POST" action="{{ route('admin.users.update', $item) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="username" class="block text-xs font-semibold text-gray-700 mb-1.5">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username', $item->username) }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('username')" class="mt-1" />
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $item->email) }}" required
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">Password Baru (opsional)</label>
                    <input id="password" name="password" type="password"
                           class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-xs font-semibold text-gray-700 mb-1.5">Role</label>
                    <select id="role" name="role" required
                            class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                        <option value="user" @selected(old('role', $item->role ?? 'user') === 'user')>User</option>
                        <option value="admin" @selected(old('role', $item->role) === 'admin')>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1" />
                </div>
                <div>
                    <label for="kategori_mhs" class="block text-xs font-semibold text-gray-700 mb-1.5">Kategori Mahasiswa (opsional)</label>
                    <input id="kategori_mhs" name="kategori_mhs" type="text" value="{{ old('kategori_mhs', $item->kategori_mhs) }}"
                           class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                    <x-input-error :messages="$errors->get('kategori_mhs')" class="mt-1" />
                </div>
            </div>

            <div>
                <label for="hobi" class="block text-xs font-semibold text-gray-700 mb-1.5">Hobi (opsional)</label>
                <input id="hobi" name="hobi" type="text" value="{{ old('hobi', $item->hobi) }}"
                       class="w-full px-4 py-2.5 rounded-full border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">
                <x-input-error :messages="$errors->get('hobi')" class="mt-1" />
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-gray-700 mb-1.5">Deskripsi (opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 rounded-2xl border border-gray-300 text-sm focus:ring-2 focus:ring-[#FF8A00] focus:outline-none">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#FF8A00] hover:bg-[#e07900] text-white text-sm font-semibold shadow-md transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-full border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
