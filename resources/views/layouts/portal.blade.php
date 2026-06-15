<!DOCTYPE html>
<html lang="pt-BR" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php $site_favicon = \App\Models\SystemSetting::where('key', 'site_favicon')->value('value'); @endphp
    <title>@hasSection('title')@yield('title') — @endif{{ $settings['portal_title']->value ?? 'Portal do Cliente' }}</title>
    @if(!empty($site_favicon))
        <link rel="icon" href="{{ asset($site_favicon) }}">
    @endif

    <!-- Open Graph / WhatsApp Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $settings['portal_title']->value ?? 'Portal do Cliente' }}">
    <meta property="og:description" content="Agende seu horário no {{ $settings['portal_title']->value ?? 'Portal' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @php
        // Fetch site_og_image directly if needed, or check if it's already in $settings
        $ogImage = \App\Models\SystemSetting::where('key', 'site_og_image')->value('value');
        $logoImage = \App\Models\SystemSetting::where('key', 'logo_url')->value('value');
    @endphp
    @if(!empty($ogImage))
        <meta property="og:image" content="{{ asset($ogImage) }}">
    @elseif(!empty($logoImage))
        <meta property="og:image" content="{{ asset($logoImage) }}">
    @endif
    <meta name="description" content="@yield('description', 'O refúgio do homem moderno. Serviços premium, grooming artesanal e sorteios exclusivos.')">

    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-symbols.css') }}">
    <script src="https://unpkg.com/htmx.org@1.9.12"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

        :root {
            --gold: #f2ca50;
            --gold-rich: #BF9B30;
            --gold-antique: #D4AF37;
            --cream: #F4F3EF;
            --surface: #121412;
            --surface-card: #252525;
            --surface-container: #1f201e;
            --surface-low: #1b1c1a;
            --surface-lowest: #0d0f0d;
            --surface-high: #292a28;
            --on-surface: #e3e2df;
            --on-surface-variant: #d0c5af;
            --outline: #99907c;
            --outline-variant: #4d4635;
        }

        .font-headline { font-family: 'Georgia', 'Times New Roman', 'Libre Caslon Text', serif; }
        .font-body { font-family: 'Inter', 'Hanken Grotesk', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        body {
            font-family: 'Inter', 'Hanken Grotesk', sans-serif;
            background-color: var(--surface);
            color: var(--on-surface);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(242, 202, 80, 0.15); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(242, 202, 80, 0.3); }

        ::selection { background: rgba(242, 202, 80, 0.3); color: #fff; }

        /* Gold Dust Particles */
        @keyframes goldDust {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            20% { opacity: 0.5; }
            100% { transform: translateY(-100vh) scale(0.5); opacity: 0; }
        }
        .dust-container { position: absolute; inset: 0; pointer-events: none; z-index: 1; overflow: hidden; }
        .dust-particle {
            position: absolute;
            background: radial-gradient(circle, var(--gold) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0;
            animation: goldDust 15s linear infinite;
        }

        /* Glass Panel */
        .glass-panel {
            background: rgba(31, 32, 30, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(242, 202, 80, 0.1);
        }

        /* Metallic Shimmer Effect */
        .metallic-shimmer { position: relative; overflow: hidden; }
        .metallic-shimmer::after {
            content: '';
            position: absolute;
            top: -50%; left: -150%;
            width: 100%; height: 200%;
            background: linear-gradient(115deg, transparent 0%, rgba(242, 202, 80, 0.25) 50%, transparent 100%);
            transform: rotate(25deg);
            animation: shimmer-metallic 6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }
        @keyframes shimmer-metallic {
            0% { left: -150%; }
            100% { left: 150%; }
        }

        /* Fade Reveal Animation */
        .fade-reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fade-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scanning Line for Vault */
        .scanning-line {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            animation: scanning 3s linear infinite;
            z-index: 20;
            opacity: 0;
        }
        .vault-active .scanning-line { opacity: 1; }
        @keyframes scanning {
            0% { top: 0%; }
            100% { top: 100%; }
        }

        /* Gold Border Gradient */
        .gold-border-gradient {
            position: relative;
            background: linear-gradient(var(--surface), var(--surface)) padding-box,
                        linear-gradient(135deg, rgba(242,202,80,0.4), rgba(242,202,80,0.05), rgba(242,202,80,0.4)) border-box;
            border: 1px solid transparent;
        }

        /* Reveal Animation */
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-reveal-up { animation: revealUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Button Press Effect */
        .btn-press:active { transform: scale(0.95); }
    </style>
</head>
<body class="overflow-x-hidden selection:bg-[#f2ca50]/30 selection:text-white min-h-screen flex flex-col">

    <!-- Desktop Header (Glassmorphism) -->
    <header class="hidden md:block fixed top-0 w-full z-[100] glass-panel border-b border-[#f2ca50]/10">
        <nav class="max-w-[1280px] mx-auto px-6 md:px-12 py-4 flex justify-between items-center">
            <div class="flex-1 flex justify-start items-center gap-10">
                @foreach($portalMenus['header_left'] ?? [] as $menu)
                    @php 
                        $navUrl = $menu->url;
                        if (str_starts_with($navUrl, '#')) {
                            $navUrl = request()->routeIs('portal.index') ? $navUrl : route('portal.index') . $navUrl;
                        } elseif (!str_starts_with($navUrl, 'http') && !str_starts_with($navUrl, '/')) {
                            $navUrl = '/' . $navUrl;
                        }
                    @endphp
                    <a class="text-[12px] font-bold tracking-[0.2em] uppercase hover:text-[#f2ca50] transition-all text-[#d0c5af]" href="{{ $navUrl }}" target="{{ $menu->target }}">{{ $menu->label }}</a>
                @endforeach
            </div>
            <a class="flex flex-col items-center gap-2 group flex-shrink-0" href="{{ route('portal.index') }}">
                <img alt="Peregrinos Logo" class="h-14 w-14 rounded-full border border-[#f2ca50]/20 transition-transform duration-700 group-hover:scale-110" src="{{ asset($settings['portal_logo']->value ?? 'images/portal/logo.jpg') }}">
                <span class="font-headline font-bold tracking-[0.5em] uppercase text-[#f2ca50] text-[11px]">{{ $settings['portal_title']->value ?? 'Peregrinos' }}</span>
            </a>
            <div class="flex-1 flex justify-end items-center gap-10">
                @foreach($portalMenus['header_right'] ?? [] as $menu)
                    @php 
                        $navUrl = $menu->url;
                        if (str_starts_with($navUrl, '#')) {
                            $navUrl = request()->routeIs('portal.index') ? $navUrl : route('portal.index') . $navUrl;
                        } elseif (!str_starts_with($navUrl, 'http') && !str_starts_with($navUrl, '/')) {
                            $navUrl = '/' . $navUrl;
                        }
                    @endphp
                    <a class="text-[12px] font-bold tracking-[0.2em] uppercase hover:text-[#f2ca50] transition-all text-[#d0c5af]" href="{{ $navUrl }}" target="{{ $menu->target }}">{{ $menu->label }}</a>
                @endforeach
                <a href="{{ $settings['header_btn_link']->value ?? route('portal.tickets') }}" target="_blank" class="px-6 py-3 bg-[#f2ca50] text-[#6b5500] text-[11px] font-bold tracking-[0.2em] uppercase hover:brightness-110 transition-all metallic-shimmer rounded-[16px] ml-4 btn-press">
                    {{ $settings['header_btn_text']->value ?? 'AGENDAR' }}
                </a>
            </div>
        </nav>
    </header>

    <!-- Mobile Header -->
    <header class="md:hidden fixed top-0 w-full z-[100] bg-[#121412]/80 backdrop-blur-xl border-b border-white/5 py-4 flex justify-center items-center">
        <a href="{{ route('portal.index') }}" class="flex items-center gap-3">
            <img alt="Peregrinos Logo" class="h-10 w-10 rounded-full border border-[#f2ca50]/20" src="{{ asset($settings['portal_logo']->value ?? 'images/portal/logo.jpg') }}">
            <span class="font-headline font-bold tracking-[0.4em] uppercase text-[#f2ca50] text-[12px]">{{ $settings['portal_title']->value ?? 'Peregrinos' }}</span>
        </a>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="bg-[#0d0f0d] border-t border-white/5 pt-24 pb-32 md:py-24 px-6 md:px-12">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-20">
            <div class="space-y-8">
                <span class="font-headline font-bold tracking-[0.4em] uppercase text-[#f2ca50] text-2xl">{{ mb_strtoupper($settings['portal_title']->value ?? 'PEREGRINOS') }}</span>
                <p class="text-[#d0c5af]/60 text-sm leading-relaxed max-w-xs">{{ $settings['footer_about']->value ?? 'Elevando o padrão do cuidado masculino com maestria, tradição e um olhar atento ao futuro do estilo.' }}</p>
                <div class="flex gap-4">
                    <a class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-[#d0c5af] hover:text-[#f2ca50] transition-colors" href="{{ $settings['url_instagram']->value ?? '#' }}" target="_blank">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-[#d0c5af] hover:text-[#f2ca50] transition-colors" href="{{ $settings['url_facebook']->value ?? '#' }}" target="_blank">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                </div>
            </div>
            <div>
                <h6 class="text-[#e3e2df] font-bold tracking-[0.2em] uppercase text-[12px] mb-8">EXPLORAR</h6>
                <ul class="space-y-4 text-[#d0c5af]/60 text-sm">
                    @foreach($portalMenus['footer'] ?? [] as $menu)
                        @php 
                            $navUrl = $menu->url;
                            if (str_starts_with($navUrl, '#')) {
                                $navUrl = request()->routeIs('portal.index') ? $navUrl : route('portal.index') . $navUrl;
                            } elseif (!str_starts_with($navUrl, 'http') && !str_starts_with($navUrl, '/')) {
                                $navUrl = '/' . $navUrl;
                            }
                        @endphp
                        <li><a class="hover:text-[#f2ca50] transition-colors" href="{{ $navUrl }}" target="{{ $menu->target }}">{{ $menu->label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h6 class="text-[#e3e2df] font-bold tracking-[0.2em] uppercase text-[12px] mb-8">LOCALIZAÇÃO</h6>
                <div class="text-[#d0c5af]/60 text-sm space-y-4">
                    <p>{!! $settings['footer_address']->value ?? 'Av. da Liberdade, 1024<br>São Paulo, SP<br>CEP: 01311-000' !!}</p>
                    <p class="text-[#e3e2df] font-bold">{{ $settings['footer_phone']->value ?? '+55 (11) 9999-0000' }}</p>
                </div>
            </div>
            <div>
                <h6 class="text-[#e3e2df] font-bold tracking-[0.2em] uppercase text-[12px] mb-8">NEWSLETTER</h6>
                <p class="text-[#d0c5af]/60 text-sm mb-6">Inscreva-se para receber convites exclusivos e novidades.</p>
                <div class="relative">
                    <input class="w-full bg-white/5 border border-white/10 px-4 py-3 text-sm focus:outline-none focus:border-[#f2ca50]/40 rounded-none text-[#e3e2df] placeholder:text-[#d0c5af]/40" placeholder="Seu e-mail" type="email">
                    <button class="absolute right-1 top-1 bottom-1 px-4 bg-[#f2ca50] text-[#6b5500] hover:brightness-110 transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="max-w-[1280px] mx-auto pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] text-[#d0c5af]/40 uppercase tracking-widest">
            <span>&copy; {{ date('Y') }} BARBEARIA PEREGRINOS. TODOS OS DIREITOS RESERVADOS.</span>
            <div class="flex gap-8">
                <a class="hover:text-[#e3e2df] transition-colors" href="{{ $settings['url_privacy_policy']->value ?? '#' }}">PRIVACY POLICY</a>
                <a class="hover:text-[#e3e2df] transition-colors" href="{{ $settings['url_terms_service']->value ?? '#' }}">TERMS OF SERVICE</a>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 w-full z-[150] bg-[#292a28]/95 backdrop-blur-xl border-t border-[#f2ca50]/10 flex justify-around items-center pb-[env(safe-area-inset-bottom)] px-2 pt-2 shadow-[0_-10px_40px_rgba(0,0,0,0.5)]">
        @foreach($portalMenus['mobile_bottom'] ?? [] as $menu)
            @php 
                $navUrl = $menu->url;
                if (str_starts_with($navUrl, '#')) {
                    $navUrl = request()->routeIs('portal.index') ? $navUrl : route('portal.index') . $navUrl;
                } elseif (!str_starts_with($navUrl, 'http') && !str_starts_with($navUrl, '/')) {
                    $navUrl = '/' . $navUrl;
                }
                
                $isActive = false;
                if (request()->url() == $navUrl || request()->fullUrl() == $navUrl) {
                    $isActive = true;
                } elseif (str_replace(route('portal.index'), '', $navUrl) != '' && str_contains(request()->url(), str_replace(route('portal.index'), '', $navUrl))) {
                    $isActive = true;
                } elseif ($navUrl == route('portal.index') && request()->routeIs('portal.index') && !str_contains($navUrl, '#')) {
                    $isActive = true;
                }
            @endphp
            <a class="flex flex-col items-center p-2 {{ $isActive ? 'text-[#f2ca50]' : 'text-[#d0c5af]/60 hover:text-[#f2ca50]' }} transition-all duration-300" href="{{ $navUrl }}" target="{{ $menu->target }}">
                <span class="material-symbols-outlined mb-1 text-2xl">{{ $menu->icon ?? 'link' }}</span>
                <span class="text-[10px] font-bold tracking-widest uppercase">{{ $menu->label }}</span>
            </a>
        @endforeach
    </nav>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Gold Dust Effect
        function createDust(containerId) {
            const container = document.getElementById(containerId);
            if (!container) return;
            for (let i = 0; i < 40; i++) {
                const p = document.createElement('div');
                p.className = 'dust-particle';
                const size = Math.random() * 2 + 0.5;
                p.style.cssText = `width:${size}px;height:${size}px;left:${Math.random()*100}%;top:${Math.random()*100}%;animation-delay:${Math.random()*15}s;animation-duration:${Math.random()*10+10}s;`;
                container.appendChild(p);
            }
        }
        createDust('hero-dust');
        createDust('vault-dust');

        // Intersection Observer for Reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-reveal').forEach(el => observer.observe(el));

        // Phone Mask
        const phoneInputs = document.querySelectorAll('.phone-mask');
        phoneInputs.forEach(phoneInput => {
            phoneInput.addEventListener('input', (e) => {
                let v = e.target.value.replace(/\D/g, '');
                if (v.length > 11) v = v.slice(0, 11);
                let f = '';
                if (v.length > 0) {
                    f = '(' + v.slice(0, 2);
                    if (v.length > 2) {
                        f += ') ' + v.slice(2, 7);
                        if (v.length > 7) f += '-' + v.slice(7, 11);
                    }
                }
                e.target.value = f;
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
    </script>

    @yield('modals')
    @stack('scripts')
</body>
</html>
