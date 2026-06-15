<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}</title>

        <!-- Open Graph / WhatsApp Sharing -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}">
        <meta property="og:description" content="Acesse o {{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}">
        <meta property="og:url" content="{{ url()->current() }}">
        @if(!empty($systemSettings['site_og_image']))
            <meta property="og:image" content="{{ asset($systemSettings['site_og_image']) }}">
        @elseif(!empty($systemSettings['logo_url']))
            <meta property="og:image" content="{{ asset($systemSettings['logo_url']) }}">
        @endif

        <!-- Fonts (Local) -->
        <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
        <!-- Font Awesome (Local) -->
        <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-background">
        <div class="min-h-screen flex flex-col sm:justify-center items-center relative overflow-hidden px-4">
            <!-- Background Elements -->
            <div class="absolute inset-0 z-0 bg-slate-50">
                <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-[#2563eb]/5 blur-[120px]"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-emerald-500/5 blur-[120px]"></div>
            </div>

            <div class="relative z-10 w-full flex flex-col items-center py-12">
                <div class="mb-8 text-center px-4">
                    <a href="/" class="flex flex-col items-center gap-3 group">
                        @if(!empty($systemSettings['logo_url']))
                            <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-md shadow-black/5 transition-transform group-hover:scale-105 duration-300">
                                <img src="{{ $systemSettings['logo_url'] }}" alt="Logo" class="max-w-full max-h-full object-contain p-2">
                            </div>
                        @else
                            <div class="w-14 h-14 bg-[#2563eb] rounded-xl flex items-center justify-center text-white text-2xl shadow-md shadow-[#2563eb]/10 transition-transform group-hover:scale-105 duration-300">
                                <i class="fas fa-layer-group"></i>
                            </div>
                        @endif
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight mt-3 font-sans">
                            {{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}
                        </h1>
                        <p class="text-slate-400 font-black text-[10px] uppercase tracking-widest font-mono mt-1">Acesso Restrito</p>
                    </a>
                </div>

                <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-md border border-slate-200 rounded-xl overflow-hidden relative transition-all duration-300">
                    <!-- Decorative Top Border -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-[#2563eb]"></div>
                    
                    {{ $slot }}
                </div>

                <div class="mt-8 text-center text-slate-400 text-xs font-mono">
                    &copy; {{ date('Y') }} {{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}. <span class="text-[#2563eb]/70 font-bold">Tecnologia e Performance.</span>
                </div>
            </div>
        </div>
    </body>
</html>
