<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin - Tambah Berita
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.nav')

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.berita.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="judul" value="Judul Berita" />
                        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul')" required autofocus />
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gambar_url" value="URL Gambar (opsional)" />
                        <x-text-input id="gambar_url" name="gambar_url" type="text" class="mt-1 block w-full" :value="old('gambar_url')" placeholder="https://example.com/image.jpg" />
                        <x-input-error :messages="$errors->get('gambar_url')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="link_tujuan" value="Link Tujuan" />
                        <x-text-input id="link_tujuan" name="link_tujuan" type="text" class="mt-1 block w-full" :value="old('link_tujuan')" placeholder="https://example.com/artikel" required />
                        <x-input-error :messages="$errors->get('link_tujuan')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="views" value="Views" />
                        <x-text-input id="views" name="views" type="number" min="0" class="mt-1 block w-full" :value="old('views', 0)" />
                        <x-input-error :messages="$errors->get('views')" class="mt-2" />
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 border rounded text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
