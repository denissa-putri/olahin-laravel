<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Olahin') }}</title>

        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-[#FBF7EE] min-h-screen flex items-center justify-center p-4 text-gray-800 antialiased">
        <div class="bg-white rounded-[32px] max-w-md w-full p-8 shadow-lg border border-orange-50">
            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-black text-[#FF7A00]">Olahin'</a>
                <p class="text-xs text-gray-500 mt-1">{{ $subtitle ?? 'Masak terencana, dompet terjaga' }}</p>
            </div>

            {{ $slot }}
        </div>
    </body>
</html>
