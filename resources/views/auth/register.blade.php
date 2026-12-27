<x-guest-layout>
    <x-slot name="subtitle">Buat akun baru untuk mulai mengatur masak &amp; belanjamu</x-slot>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                   placeholder="Nama kamu"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   placeholder="email@contoh.com"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi password"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit"
                class="w-full py-3 bg-[#FF7A00] hover:bg-[#e06b00] text-white font-semibold rounded-full shadow transition text-sm">
            Daftar
        </button>

        <p class="text-center text-xs text-gray-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#FF7A00] font-semibold hover:underline">Masuk</a>
        </p>
    </form>
</x-guest-layout>
