<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - Edit User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.users.update', $item) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="username" value="Username" />
                        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $item->username)" required autofocus />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $item->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="password" value="Password Baru (kosongkan jika tidak diubah)" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="role" value="Role" />
                            <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="user" @selected(old('role', $item->role ?? 'user') === 'user')>User</option>
                                <option value="admin" @selected(old('role', $item->role) === 'admin')>Admin</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kategori_mhs" value="Kategori Mahasiswa (opsional)" />
                            <x-text-input id="kategori_mhs" name="kategori_mhs" type="text" class="mt-1 block w-full" :value="old('kategori_mhs', $item->kategori_mhs)" />
                            <x-input-error :messages="$errors->get('kategori_mhs')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="hobi" value="Hobi (opsional)" />
                        <x-text-input id="hobi" name="hobi" type="text" class="mt-1 block w-full" :value="old('hobi', $item->hobi)" />
                        <x-input-error :messages="$errors->get('hobi')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="deskripsi" value="Deskripsi (opsional)" />
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
