@php
$s = \App\Models\Setting::instance();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sporty') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen relative flex items-center justify-center">

        {{-- 🔥 Background Image --}}
        <img src="{{ $s->logo ? Storage::url($s->logo) : asset('assets/img/logo.png') }}" class="absolute inset-0 w-full h-full object-cover"
            alt="Sport">

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

        {{-- Content --}}
        <div class="relative z-10 w-full max-w-md px-6">

            {{-- Logo --}}
            <div class="text-center mb-6">
                <a href="" class="inline-block">
                    <img src="{{ $s->logo ? Storage::url($s->logo) : asset('assets/img/logo.png') }}" alt="Logo"
                        class="w-14 mx-auto mb-2 drop-shadow-lg hover:scale-105 transition">

                    <h2 class="text-white text-xl font-bold tracking-wide hover:text-gray-200 transition">
                        Frist Rep - Admin Panel
                    </h2>
                </a>
            </div>

            {{-- Card --}}
            <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8">

                {{ $slot }}

            </div>

            {{-- Footer --}}
            <p class="text-center text-xs text-gray-300 mt-6">
                © {{ date('Y') }} Frist Rep
            </p>

        </div>

    </div>

</body>

</html>
