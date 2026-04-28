<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Ariba SOAR') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600;800&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .bg-grid-pattern {
            background-image: linear-gradient(to right, #1e293b 1px, transparent 1px),
                linear-gradient(to bottom, #1e293b 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>

<body class="font-sans text-gray-100 antialiased bg-slate-950 bg-grid-pattern min-h-screen relative overflow-hidden">

    <!-- Ambient Background Glow -->
    <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-cyan-600/20 rounded-full blur-[100px]"></div>
    </div>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
        <div class="mb-8 text-center">
            <a href="/" class="flex flex-col items-center group">
                <div
                    class="p-4 rounded-full bg-slate-900 border border-slate-700 shadow-xl shadow-cyan-500/20 group-hover:shadow-cyan-500/50 transition-all duration-500 scale-110">
                    <x-application-logo class="w-20 h-20 fill-current text-cyan-400" />
                </div>
                <h1
                    class="mt-6 text-4xl font-extrabold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 uppercase font-mono drop-shadow-lg">
                    {{ config('app.name', 'Ariba SOAR') }}
                </h1>
                <p class="text-slate-500 text-sm tracking-[0.3em] font-mono mt-2 font-bold opacity-80">SECURE OPERATIONS
                    CENTER</p>
            </a>
        </div>

        <div
            class="w-full sm:max-w-lg mt-8 px-10 py-10 bg-slate-900/90 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl ring-1 ring-white/10 relative overflow-hidden">
            <!-- Top border accent -->
            <div
                class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-cyan-500 to-transparent opacity-50">
            </div>

            {{ $slot }}
        </div>

        <div class="mt-8 text-slate-500 text-sm font-mono tracking-wider">
            SYSTEM STATUS: <span
                class="text-green-400 font-bold drop-shadow-[0_0_5px_rgba(74,222,128,0.5)]">ONLINE</span> &bull; V1.0.0
        </div>
    </div>
</body>

</html>