@if(request()->header('HX-Request'))
    @include('layouts.htmx')
@else
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $systemSettings['system_name'] ?? 'Painel Administrativo' }} — @yield('title', 'Dashboard')</title>
    
    @if(!empty($systemSettings['site_favicon']))
        <link rel="icon" href="{{ asset($systemSettings['site_favicon']) }}">
    @endif

    <!-- Fonts (Local) -->
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <!-- Material Symbols (Local) -->
    <link rel="stylesheet" href="{{ asset('css/material-symbols.css') }}">

    <!-- Font Awesome (Local) -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

    <!-- Scripts (Local - jQuery First) -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-mask/jquery.mask.min.js') }}"></script>
    <script src="{{ asset('vendor/htmx/htmx.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>

    <!-- DataTables CSS (Local) -->
    <link rel="stylesheet" href="{{ asset('vendor/datatables/jquery.dataTables.min.css') }}">

    <!-- Vite (depois do jQuery para Alpine não conflitar) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- ╔══════════════════════════════════════════════════
         ║ SIDEBAR TOGGLE — script inline puro no <head>
         ║ DEVE ficar aqui para estar disponível ANTES
         ║ que qualquer bundle Vite/Alpine processe a página
         ╚══════════════════════════════════════════════════ -->
    <script>
        /* ── Mobile: abre/fecha sidebar com overlay ── */
        function openSidebar() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.style.transform = 'translateX(0)';
            sidebar.setAttribute('data-open', '1');
            overlay.style.display = 'block';
            requestAnimationFrame(function() { overlay.style.opacity = '1'; });
        }
        function closeSidebar() {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.style.transform = '';
            sidebar.removeAttribute('data-open');
            overlay.style.opacity = '0';
            setTimeout(function() { overlay.style.display = 'none'; }, 300);
        }

        /* ── Desktop: alterna entre colapsado (80px) e expandido (280px) ── */
        function toggleDesktopSidebar() {
            var isCollapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed ? '1' : '0');
            updateToggleIcon();
        }

        function updateToggleIcon() {
            var btn = document.getElementById('sidebar-toggle-btn');
            if (!btn) return;
            var isCollapsed = document.body.classList.contains('sidebar-collapsed');
            // O CSS já rotaciona o chevron via classe no body — apenas atualiza o title
            btn.title = isCollapsed ? 'Expandir menu' : 'Recolher menu';
        }

        /* ── Roteador: mobile abre overlay, desktop alterna colapso ── */
        function toggleSidebar() {
            if (window.innerWidth < 1024) {
                var sidebar = document.getElementById('sidebar');
                if (!sidebar) return;
                if (sidebar.getAttribute('data-open') === '1') {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            } else {
                toggleDesktopSidebar();
            }
        }

        /* ── Restaura estado do localStorage antes do render ── */
        (function() {
            if (localStorage.getItem('sidebarCollapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        })();
    </script>


    <style>
        /* ─── BASE ─── */
        * { -webkit-font-smoothing: antialiased; }
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* ─── SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(100, 116, 139, 0.2); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.4); }

        /* ─── SIDEBAR ─── */
        #sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 280px;
            background: {{ $systemSettings['primary_color'] ?? '#1c2434' }};
            color: #8a99af;
            display: flex;
            flex-direction: column;
            z-index: 60;
            transform: translateX(-100%);
            transition: all 0.3s ease-in-out;
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Tablet/Desktop Menor: sidebar colapsada em 80px */
        @media (min-width: 1024px) {
            #sidebar {
                transform: translateX(0);
                width: 80px;
            }
        }

        /* Desktop Padrão: sidebar expandida em 280px */
        @media (min-width: 1280px) {
            #sidebar { width: 280px; }
        }

        /* ── Forçar colapso manual pelo toggle (overrides breakpoints) ── */
        @media (min-width: 1024px) {
            body.sidebar-collapsed #sidebar { width: 80px !important; }
            body.sidebar-collapsed #topbar { left: 80px !important; }
            body.sidebar-collapsed #main-wrapper { margin-left: 80px !important; }

            body:not(.sidebar-collapsed) #sidebar { width: 280px !important; }
            body:not(.sidebar-collapsed) #topbar { left: 280px !important; }
            body:not(.sidebar-collapsed) #main-wrapper { margin-left: 280px !important; }

            /* Itens de menu: esconde texto no colapso forçado */
            body.sidebar-collapsed #sidebar .nav-text { display: none !important; }
            body.sidebar-collapsed #sidebar .nav-category-label { display: none !important; }
            body.sidebar-collapsed #sidebar .sidebar-user-info { display: none !important; }
            body.sidebar-collapsed #sidebar .sidebar-logo-text { display: none !important; }
            body.sidebar-collapsed #sidebar .nav-item { justify-content: center; padding: 12px 0; gap: 0; }
            body.sidebar-collapsed #sidebar .nav-logo-wrap { justify-content: center; }

            /* Expandido forçado: mostra tudo */
            body:not(.sidebar-collapsed) #sidebar .nav-text { display: inline !important; }
            body:not(.sidebar-collapsed) #sidebar .nav-category-label { display: block !important; }
            body:not(.sidebar-collapsed) #sidebar .sidebar-user-info { display: block !important; }
            body:not(.sidebar-collapsed) #sidebar .sidebar-logo-text { display: flex !important; }
            body:not(.sidebar-collapsed) #sidebar .nav-item { justify-content: flex-start; padding: 11px 16px; gap: 14px; }
            body:not(.sidebar-collapsed) #sidebar .nav-logo-wrap { justify-content: flex-start; }
        }

        #sidebar-overlay {
            transition: opacity 0.3s ease;
        }

        /* ─── BOTÃO CIRCULAR DE TOGGLE (fixo na borda da sidebar) ─── */
        #sidebar-toggle-btn {
            display: none; /* oculto no mobile */
            position: fixed;
            top: 72px;
            /* Posiciona na borda direita da sidebar expandida (280px) */
            left: calc(280px - 16px);
            width: 32px;
            height: 32px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 9999px;
            z-index: 65;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            transition: left 0.3s ease-in-out, transform 0.2s ease, box-shadow 0.2s ease;
        }
        #sidebar-toggle-btn:hover {
            background: #f8fafc;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18);
            transform: scale(1.12);
        }
        #sidebar-toggle-btn .chevron-icon {
            font-size: 18px;
            color: #475569;
            transition: transform 0.3s ease-in-out;
            user-select: none;
            line-height: 1;
        }
        /* Chevron aponta para esquerda (‹) = menu expandido */
        body:not(.sidebar-collapsed) #sidebar-toggle-btn .chevron-icon {
            transform: rotate(0deg);
        }
        /* Chevron aponta para direita (›) = menu colapsado */
        body.sidebar-collapsed #sidebar-toggle-btn .chevron-icon {
            transform: rotate(180deg);
        }

        /* Desktop lg (80px colapsado por breakpoint) */
        @media (min-width: 1024px) {
            #sidebar-toggle-btn {
                display: flex;
                left: calc(80px - 16px);
            }
        }
        /* Desktop xl (280px expandido por breakpoint) */
        @media (min-width: 1280px) {
            #sidebar-toggle-btn {
                left: calc(280px - 16px);
            }
        }
        /* Toggle manual: colapsado em qualquer resolucao >= 1024px */
        @media (min-width: 1024px) {
            body.sidebar-collapsed #sidebar-toggle-btn {
                left: calc(80px - 16px);
            }
            body:not(.sidebar-collapsed) #sidebar-toggle-btn {
                left: calc(280px - 16px);
            }
        }

        /* ─── NAV LINKS ─── */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 16px;
            border-radius: 8px; /* ROUND_EIGHT (8px) */
            font-size: 14px;
            font-weight: 500;
            color: #8a99af;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            margin-bottom: 2px;
        }

        /* Modo colapsado (lg breakpoint puro, sem toggle): centraliza ícone */
        @media (min-width: 1024px) and (max-width: 1279px) {
            body:not([class*="sidebar"]) .nav-item,
            body.sidebar-collapsed .nav-item {
                justify-content: center;
                padding: 12px 0;
                gap: 0;
            }
        }

        /* Modo expandido (xl breakpoint puro): alinhamento normal */
        @media (min-width: 1280px) {
            body:not(.sidebar-collapsed) .nav-item {
                justify-content: flex-start;
                padding: 11px 16px;
                gap: 14px;
            }
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .nav-item.active {
            background: {{ $systemSettings['accent_color'] ?? '#2563eb' }} !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2) !important;
            border-left: none;
        }

        .nav-item.active .material-symbols-outlined,
        .nav-item.active i {
            color: #ffffff !important;
        }

        .nav-item-danger {
            color: #e11d48 !important; /* text-rose-600 */
        }

        .nav-item-danger:hover {
            background: #fff1f2 !important; /* bg-rose-50 */
            color: #be123c !important; /* text-rose-700 */
        }

        /* ─── TOPBAR ─── */
        #topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #ffffff;
            color: #1e293b;
            z-index: 50;
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 16px;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s ease-in-out;
        }

        /* Tablet/Desktop Menor: topbar começa após 80px */
        @media (min-width: 1024px) {
            #topbar { left: 80px; }
        }

        /* Desktop Padrão: topbar começa após 280px */
        @media (min-width: 1280px) {
            #topbar { left: 280px; }
        }

        /* ─── MAIN CONTENT ─── */
        #main-wrapper {
            padding-top: 64px;
            min-height: 100vh;
            transition: all 0.3s ease-in-out;
        }

        /* Tablet/Desktop Menor: margem de 80px */
        @media (min-width: 1024px) {
            #main-wrapper { margin-left: 80px; }
        }

        /* Desktop Padrão: margem de 280px */
        @media (min-width: 1280px) {
            #main-wrapper { margin-left: 280px; }
        }

        /* ─── SPA PROGRESS ─── */
        #spa-progress {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 3px;
            background: #2563eb;
            z-index: 9999;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.2s ease;
        }
        #spa-progress.htmx-request { transform: scaleX(1); }
        .nav-item.htmx-request { opacity: 0.6; pointer-events: none; }
        .nav-item * { pointer-events: none; }

        /* ─── CARDS & COMPONENTS ─── */
        .card-neo {
            background: white;
            border-radius: 12px; /* rounded-xl (12px) */
            border: 1px solid rgba(226, 232, 240, 0.6); /* border-slate-200/60 */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            transition: all 0.3s ease;
        }
 
        .card-neo:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .btn-neo {
            display: inline-flex;
            align-items: center;
            border-radius: 8px; /* rounded-lg (8px) */
            font-weight: 750;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-neo:hover { transform: translateY(-1px); }
        .btn-neo:active { transform: translateY(0); }

        .btn-action {
            width: 40px; height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px; /* ROUND_EIGHT (8px) */
            transition: all 0.25s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        .input-neo {
            width: 100%;
            background: rgba(248, 250, 252, 0.5); /* bg-slate-50/50 */
            border: 1px solid #e2e8f0;
            border-radius: 8px; /* rounded-lg (8px) */
            padding: 14px 16px; /* py-3.5 px-4 */
            font-size: 14px;
            font-weight: 500;
            color: #111827; /* primary-dark */
            transition: all 0.3s ease;
            outline: none;
        }

        /* Foco com Azul Semântico conforme item 6 do Design System */
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6 !important;
            background-color: #ffffff !important;
            outline: none !important;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15) !important;
        }

        /* Campos com máscara (jquery.mask.js) e valores em Azul Royal ao focar */
        .mask-money:focus, .mask-phone:focus, .mask-cpf:focus, .mask-cpfcnpj:focus {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
            color: #2563eb !important;
        }

        .font-money {
            font-family: 'JetBrains Mono', monospace !important;
            font-weight: 800 !important;
        }

        /* ─── PRINT ─── */
        @media print {
            #sidebar, #topbar, .btn-neo, .no-print, button, form { display: none !important; }
            body { background: white !important; }
            #main-wrapper { margin: 0 !important; padding: 0 !important; }
            .card-neo { border: none !important; box-shadow: none !important; }
        }

        .print-header, .print-footer { display: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

    <!-- SPA Progress Bar -->
    <div id="spa-progress"></div>

    <!-- ═══════════════════════════════════════
         SIDEBAR OVERLAY (mobile)
    ═══════════════════════════════════════ -->
    <div id="sidebar-overlay"
         style="display:none; opacity:0; transition: opacity 0.3s ease;"
         class="fixed inset-0 bg-black/50 z-[59]"
         onclick="closeSidebar()"></div>

    <!-- ═══════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════ -->
    <aside id="sidebar">

        <!-- Logo -->
        <div class="nav-logo-wrap px-4 py-6 flex items-center gap-3 shrink-0 lg:justify-center xl:justify-start">
            @if(!empty($systemSettings['logo_url']))
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-md shrink-0">
                    <img src="{{ $systemSettings['logo_url'] }}" alt="Logo" class="max-w-full max-h-full object-contain p-1">
                </div>
            @else
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shadow-md shrink-0" style="background-color: {{ $systemSettings['accent_color'] ?? '#2563eb' }};">
                    <span class="text-white text-md font-black tracking-tighter">{{ substr($systemSettings['system_acronym'] ?? 'SAD', 0, 3) }}</span>
                </div>
            @endif
            <div class="sidebar-logo-text flex flex-col min-w-0 lg:hidden xl:flex">
                <span class="text-[13px] font-bold text-white tracking-tight leading-none uppercase truncate">{{ $systemSettings['system_acronym'] ?? 'SISTEMA BASE' }}</span>
                <span class="text-[8px] font-semibold text-slate-400 mt-1 uppercase tracking-wider truncate">{{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}</span>
            </div>
        </div>

        <!-- Botão circular de toggle removido daqui — agora é fixed fora da aside -->

        <!-- Nav -->
        <nav id="sidebar-nav"
             class="flex-1 px-4 pb-4 overflow-y-auto custom-scrollbar space-y-0.5"
             hx-target="#main-content"
             hx-select="#main-content"
             hx-swap="innerHTML transition:true"
             hx-push-url="true"
             hx-indicator="#spa-progress"
             hx-boost="true">

            @if(isset($menuCategories) && $menuCategories->count() > 0)
                @foreach($menuCategories as $category)
                    @if($category->name === 'CATÁLOGO')
                        @continue
                    @endif

                    @php
                        $isAlert = $category->name === 'CONTROLE DE CRISE';
                        $catColor = $isAlert ? 'text-rose-500' : 'text-slate-400';
                    @endphp
                    <p class="nav-category-label px-4 pt-6 pb-3 text-[9px] font-bold {{ $catColor }} uppercase tracking-widest font-mono lg:hidden xl:block">
                        {{ $category->name }}
                    </p>

                    @foreach($category->items as $item)
                        @if($item->is_active && (!$item->is_admin_only || (Auth::user() && Auth::user()->isAdmin())))
                            @php
                                $rawUrl = parse_url($item->url, PHP_URL_PATH) ?? $item->url;
                                $itemUrlClean = trim($rawUrl, '/');
                                $isActive = $itemUrlClean === '' ? request()->is('/') : (request()->is($itemUrlClean) || request()->is($itemUrlClean . '/*'));
                                $isDanger = $category->name === 'CONTROLE DE CRISE';
                            @endphp
                            <a href="{{ str_starts_with($item->url, 'http') ? $item->url : url($item->url) }}"
                               title="{{ $item->title }}"
                               class="nav-item {{ $isActive ? 'active' : '' }} {{ $isDanger && !$isActive ? 'nav-item-danger' : '' }}">
                                <i class="{{ $item->icon ?: 'fas fa-link' }} w-5 text-[15px] shrink-0"></i>
                                <span class="nav-text lg:hidden xl:inline truncate">{{ $item->title }}</span>
                                @if($item->title === 'Zona de Risco')
                                    <span class="ml-auto w-2 h-2 rounded-full bg-rose-500 animate-ping lg:hidden xl:inline-block"></span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                @endforeach
            @else
                <p class="nav-category-label px-4 pt-6 pb-3 text-[10px] font-black text-slate-500 uppercase tracking-[0.25em] lg:hidden xl:block">Navegação Principal</p>
                <a href="{{ route('dashboard') }}"
                   title="Dashboard"
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="material-symbols-outlined text-[20px] shrink-0">dashboard</span>
                    <span class="nav-text lg:hidden xl:inline">Dashboard</span>
                </a>
            @endif

            {{-- Portal Público (Fixo para Admins) --}}
            @if(Auth::user() && Auth::user()->isAdmin())
                <p class="nav-category-label px-4 pt-6 pb-3 text-[9px] font-bold text-slate-400 uppercase tracking-widest font-mono lg:hidden xl:block">Portal Público</p>
                
                @if(isset($menuCategories))
                    @php $catalogo = $menuCategories->firstWhere('name', 'CATÁLOGO'); @endphp
                    @if($catalogo && $catalogo->items)
                        @foreach($catalogo->items as $item)
                            @if($item->is_active && (!$item->is_admin_only || (Auth::user() && Auth::user()->isAdmin())))
                                @php
                                    $rawUrl = parse_url($item->url, PHP_URL_PATH) ?? $item->url;
                                    $itemUrlClean = trim($rawUrl, '/');
                                    $isActive = $itemUrlClean === '' ? request()->is('/') : (request()->is($itemUrlClean) || request()->is($itemUrlClean . '/*'));
                                @endphp
                                <a href="{{ str_starts_with($item->url, 'http') ? $item->url : url($item->url) }}"
                                   title="{{ $item->title }}"
                                   class="nav-item {{ $isActive ? 'active' : '' }}">
                                    <i class="{{ $item->icon ?: 'fas fa-link' }} w-5 text-[15px] shrink-0"></i>
                                    <span class="nav-text lg:hidden xl:inline truncate">{{ $item->title }}</span>
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endif

                <a href="{{ route('admin.portal.settings') }}" title="Configurações (Textos)" class="nav-item {{ request()->routeIs('admin.portal.settings') ? 'active' : '' }}">
                    <i class="fas fa-globe w-5 text-[15px] shrink-0"></i>
                    <span class="nav-text lg:hidden xl:inline">Configurações (Textos)</span>
                </a>
                <a href="{{ route('admin.portal.professionals.index') }}" title="Os Artífices (Equipe)" class="nav-item {{ request()->routeIs('admin.portal.professionals.*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5 text-[15px] shrink-0"></i>
                    <span class="nav-text lg:hidden xl:inline">Os Artífices (Equipe)</span>
                </a>
                <a href="{{ route('admin.portal.menus.index') }}" title="Menus de Navegação" class="nav-item {{ request()->routeIs('admin.portal.menus.*') ? 'active' : '' }}">
                    <i class="fas fa-bars w-5 text-[15px] shrink-0"></i>
                    <span class="nav-text lg:hidden xl:inline">Menus de Navegação</span>
                </a>
            @endif

            <!-- Logout -->
            <div class="pt-4 px-2">
                <form method="POST" action="{{ route('logout') }}" hx-boost="false">
                    @csrf
                    <button type="submit"
                            title="Encerrar Sessão"
                            class="nav-item w-full nav-item-danger">
                        <i class="fas fa-power-off w-5 text-[14px] shrink-0"></i>
                        <span class="nav-text lg:hidden xl:inline">Encerrar Sessão</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Footer -->
        <div class="px-4 pb-4 shrink-0 mt-auto">
            <div class="p-3 bg-[#111827] rounded-xl border border-white/5 flex items-center gap-3 lg:justify-center xl:justify-start">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-xs font-mono shrink-0" style="background-color: {{ $systemSettings['accent_color'] ?? '#2563eb' }};">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </div>
                <div class="sidebar-user-info min-w-0 lg:hidden xl:block">
                    <p class="text-[11px] font-bold text-white truncate leading-none">{{ Auth::user()->name ?? 'Administrador' }}</p>
                    <p class="text-[9px] text-slate-400 truncate mt-1">{{ Auth::user()->getRoleLabelAttribute() ?? 'Administrador' }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ═══════════════════════════════════════
         BOTÃO CIRCULAR TOGGLE SIDEBAR (fixed, fora da aside para evitar overflow clip)
    ═══════════════════════════════════════ -->
    <button id="sidebar-toggle-btn" onclick="toggleSidebar()" title="Recolher menu">
        <span class="material-symbols-outlined chevron-icon">chevron_left</span>
    </button>

    <!-- ═══════════════════════════════════════
         TOPBAR
    ═══════════════════════════════════════ -->
    <header id="topbar">
        <!-- Hamburguer: apenas mobile -->
        <button class="lg:hidden p-2 rounded-xl hover:bg-slate-100 transition-colors flex items-center justify-center"
                onclick="toggleSidebar()" id="toggle-sidebar">
            <span class="material-symbols-outlined text-slate-800 text-[24px]">menu</span>
        </button>

        <!-- Título e Subtítulos da Esquerda -->
        <div class="flex flex-col gap-1 min-w-0">
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider font-mono leading-none">{{ $systemSettings['system_name'] ?? 'Painel Administrativo' }}</p>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[12px] font-extrabold text-slate-900 tracking-tight leading-tight uppercase font-mono">{{ $systemSettings['system_acronym'] ?? 'PADRÃO AZUL' }}</span>
                <span class="text-[9px] font-bold bg-slate-100 text-slate-650 px-2 py-0.5 rounded border border-slate-200 uppercase font-mono">SISTEMA BASE</span>
            </div>
        </div>

        <!-- Direita: Informações do Usuário logado -->
        <div class="ml-auto flex items-center gap-4 shrink-0">
            <!-- Notifications -->
            <div class="relative group" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" class="relative p-2 text-slate-400 hover:text-blue-600 transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">notifications</span>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    @endif
                </button>
                
                <!-- Dropdown -->
                <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all">
                    <div class="bg-slate-50 border-b border-slate-100 px-4 py-3 flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider font-mono">Notificações</span>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-full font-mono">{{ auth()->user()->unreadNotifications->count() }} novas</span>
                        @endif
                    </div>
                    <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 custom-scrollbar">
                        @forelse(auth()->user()->notifications()->take(5)->get() as $notification)
                            <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50 transition-colors {{ $notification->read_at ? 'opacity-70' : 'bg-blue-50/30' }}">
                                <p class="text-xs text-slate-800 font-medium">{{ $notification->data['message'] ?? 'Nova notificação' }}</p>
                                <p class="text-[10px] text-slate-500 font-mono mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </a>
                        @empty
                            <div class="px-4 py-6 text-center text-slate-400 text-xs font-medium">Nenhuma notificação encontrada.</div>
                        @endforelse
                    </div>
                    <div class="bg-slate-50 border-t border-slate-100 p-2 text-center">
                        <form action="{{ route('notifications.read_all') ?? '#' }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-widest font-mono">Marcar todas como lidas</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="text-right hidden md:block">
                <p class="text-[9px] font-bold text-slate-450 uppercase tracking-wider font-mono leading-none">{{ Auth::user()->email ?? 'admin@sistema.com' }}</p>
                <div class="flex items-center gap-1.5 mt-1 justify-end">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <p class="text-[10px] font-bold text-emerald-600 font-mono">Online</p>
                </div>
            </div>
        </div>
    </header>

    <!-- ═══════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════ -->
    <div id="main-wrapper">
        <div id="main-content"
             class="p-6 md:p-10 max-w-[1600px] mx-auto w-full transition-opacity duration-300 flex flex-col min-h-[calc(100vh-64px)]"
             hx-target="#main-content"
             hx-select="#main-content"
             hx-swap="innerHTML transition:true"
             hx-boost="true">
            <div class="flex-grow">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
            
            <!-- Rodapé Escuro da Imagem -->
            <footer class="mt-10 bg-primary text-slate-400 text-[10px] px-6 py-4 rounded-xl flex flex-col sm:flex-row items-center justify-between gap-4 font-mono" style="background-color: {{ $systemSettings['primary_color'] ?? '#1c2434' }};">
                <div class="flex items-center gap-2">
                    <span class="font-bold" style="color: {{ $systemSettings['accent_color'] ?? '#2563eb' }};">{{ $systemSettings['system_acronym'] ?? 'PADRÃO' }}</span>
                    <span>•</span>
                    <span>Desenvolvido sobre a arquitetura do Painel Administrativo Padrão Azul.</span>
                </div>
                <div class="flex items-center gap-1.5 font-bold" style="color: {{ $systemSettings['accent_color'] ?? '#2563eb' }};">
                    <span class="material-symbols-outlined text-[16px]">verified_user</span>
                    <span>Sistema Base Homologado</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('modals')

    <script>
    // ── setActiveMenu: aplica classe 'active' baseado na URL exata ou filha ──
    function setActiveMenu() {
        var currentPath = window.location.pathname.replace(/\/$/, "");
        if (currentPath === '') currentPath = '/';

        $('#sidebar-nav a').removeClass('active');
        $('#sidebar-nav a').each(function () {
            var href = $(this).attr('href');
            if (href && href !== '#' && href.indexOf('javascript') === -1) {
                try {
                    var hrefPath = new URL(href, window.location.origin).pathname.replace(/\/$/, "");
                    if (hrefPath === '') hrefPath = '/';

                    // Aplica active se for a rota exata OU se for filha dessa rota
                    if (currentPath === hrefPath || (hrefPath !== '/' && currentPath.startsWith(hrefPath + '/'))) {
                        $(this).addClass('active');
                    }
                } catch (e) {
                    // URL inválida — ignora silenciosamente
                }
            }
        });
    }

    $(document).ready(function () {
        // Persistência de scroll da sidebar
        var sidebarNav = document.getElementById('sidebar-nav');
        var savedPos = localStorage.getItem('sidebarScrollPos');
        if (savedPos && sidebarNav) sidebarNav.scrollTop = savedPos;

        // Aplica o menu ativo e o ícone correto do toggle na carga inicial
        setActiveMenu();
        updateToggleIcon();

        // Links da sidebar: fecha no mobile e persiste scroll (sem forçar .active no clique)
        $('#sidebar-nav a').on('click', function () {
            if (sidebarNav) localStorage.setItem('sidebarScrollPos', sidebarNav.scrollTop);
            if (window.innerWidth < 1024) closeSidebar();
        });

        // Configurações de Máscara dinâmica CPF/CNPJ
        var cpfCnpjMascara = function (val) {
            return val.replace(/\D/g, '').length <= 11 ? '000.000.000-009' : '00.000.000/0000-00';
        },
        cpfCnpjOptions = {
            onKeyPress: function(val, e, field, options) {
                field.mask(cpfCnpjMascara.apply({}, arguments), options);
            }
        };

        // Aplicação Inicial de Máscaras
        $('.mask-money').mask('#.##0,00', {reverse: true});
        $('.mask-phone').mask('(00) 00000-0000');
        $('.mask-cpf').mask('000.000.000-00');
        $('.mask-cpfcnpj').mask(cpfCnpjMascara, cpfCnpjOptions);

        // HTMX debug
        document.addEventListener('htmx:responseError', function (evt) {
            alert('ERRO HTMX: Código ' + evt.detail.xhr.status + ' - Tabela sumiu por isso!');
            console.error(evt.detail);
        });
        document.addEventListener('htmx:targetError', function (evt) {
            alert('ERRO HTMX: Alvo ' + evt.detail.target + ' não encontrado!');
        });
        document.addEventListener('htmx:afterSwap', function (evt) {
            htmx.process(evt.detail.elt);

            if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                window.Alpine.initTree(evt.detail.elt);
            }

            $('.mask-money').mask('#.##0,00', {reverse: true});
            $('.mask-phone').mask('(00) 00000-0000');
            $('.mask-cpf').mask('000.000.000-00');
            $('.mask-cpfcnpj').mask(cpfCnpjMascara, cpfCnpjOptions);

            if (window.innerWidth < 1024) closeSidebar();
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Atualiza o menu ativo após navegação HTMX
            setActiveMenu();
        });
    });

    // Funções Globais de Modal (Acessíveis pelo HTMX sem problemas)
    window.openModal = function(id) {
        var el = document.getElementById(id);
        if (el) {
            el.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    };
    
    window.closeModal = function(id) {
        var el = document.getElementById(id);
        if (el) {
            el.classList.add('hidden');
            document.body.style.overflow = '';
        }
    };
    </script>
    @stack('scripts')
</body>
</html>
@endif
