<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="farrel@olahin.com"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#FF7A00] text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mb-6 text-xs">
            <label for="remember_me" class="inline-flex items-center text-gray-600">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#FF7A00] shadow-sm focus:ring-[#FF7A00]" name="remember">
                <span class="ms-2">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-gray-500 hover:text-[#FF7A00] hover:underline" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full py-3 bg-[#FF7A00] hover:bg-[#e06b00] text-white font-semibold rounded-full shadow transition text-sm">
            Masuk
        </button>

        @if (Route::has('register'))
            <p class="text-center text-xs text-gray-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#FF7A00] font-semibold hover:underline">
                    Daftar sekarang
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
