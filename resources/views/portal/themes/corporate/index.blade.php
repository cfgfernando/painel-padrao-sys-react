<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portalSettings['portal_title'] ?? $systemSettings['system_name'] ?? 'Empresa Core' }} — Soluções Corporativas</title>

    <!-- Google Fonts: Libre Franklin & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS (Vite / CDN Fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1c2434',
                        accent: {
                            DEFAULT: '{{ $portalSettings['portal_primary_color'] ?? "#f59e0b" }}',
                            hover: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['Libre Franklin', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-amber-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3 group">
                @if(!empty($portalSettings['portal_logo']))
                    <img src="{{ $portalSettings['portal_logo'] }}" alt="Logo" class="h-10 w-auto object-contain">
                @else
                    <div class="w-10 h-10 rounded-xl bg-primary text-amber-500 flex items-center justify-center font-extrabold text-xl shadow-md group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr($portalSettings['portal_title'] ?? 'C', 0, 1)) }}
                    </div>
                @endif
                <span class="text-xl font-extrabold text-primary tracking-tight">
                    {{ $portalSettings['portal_title'] ?? 'Core Platform' }}
                </span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-600">
                <a href="#inicio" class="hover:text-amber-500 transition-colors">Início</a>
                <a href="#recursos" class="hover:text-amber-500 transition-colors">Recursos</a>
                <a href="#sobre" class="hover:text-amber-500 transition-colors">Sobre Nós</a>
                <a href="#contato" class="hover:text-amber-500 transition-colors">Contato</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg border border-slate-200 text-slate-700 text-sm font-bold hover:bg-slate-100 transition-colors">
                    Área do Cliente / Admin
                </a>
                <a href="#contato" class="hidden sm:inline-flex px-5 py-2.5 rounded-lg bg-accent text-white text-sm font-bold hover:bg-accent-hover transition-colors shadow-sm">
                    Solicitar Demonstração
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="relative py-20 lg:py-32 overflow-hidden bg-gradient-to-b from-white to-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-6">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-widest">
                    {{ $portalSettings['hero_badge'] ?? 'TECNOLOGIA & EFICIÊNCIA' }}
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-primary tracking-tight leading-tight">
                    {{ $portalSettings['hero_title'] ?? 'Transforme a gestão do seu negócio com excelência' }}
                </h1>

                <p class="text-lg text-slate-600 font-normal leading-relaxed">
                    {{ $portalSettings['hero_subtitle'] ?? 'Uma plataforma intuitiva, completa e totalmente personalizada para impulsionar os resultados da sua empresa.' }}
                </p>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ $portalSettings['hero_cta_link'] ?? '#contato' }}" class="w-full sm:w-auto px-8 py-4 bg-accent hover:bg-accent-hover text-white text-base font-bold rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                        {{ $portalSettings['hero_cta_text'] ?? 'Fale com um Especialista' }} <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                    <a href="#recursos" class="w-full sm:w-auto px-8 py-4 bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 text-base font-bold rounded-xl transition-colors shadow-sm">
                        Conheça as Soluções
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features / Recursos -->
    <section id="recursos" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <h2 class="text-3xl font-extrabold text-primary">Nossos Diferenciais</h2>
                <p class="text-slate-500">Desenvolvido com foco na simplicidade, segurança e controle total.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-md transition-shadow space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl font-bold">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary">{{ $portalSettings['feature1_title'] ?? 'Gestão Inteligente' }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $portalSettings['feature1_desc'] ?? 'Acompanhe métricas em tempo real e tome decisões estratégicas embasadas em dados.' }}</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-md transition-shadow space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl font-bold">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary">{{ $portalSettings['feature2_title'] ?? '100% Responsivo' }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $portalSettings['feature2_desc'] ?? 'Acesse seu painel com segurança de qualquer dispositivo: celular, tablet ou computador.' }}</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:shadow-md transition-shadow space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl font-bold">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary">{{ $portalSettings['feature3_title'] ?? 'Segurança Garantida' }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $portalSettings['feature3_desc'] ?? 'Controle avançado de acessos com auditoria completa de atividades realizadas no sistema.' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="sobre" class="py-20 bg-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-widest font-mono">SOBRE NÓS</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-primary">
                        {{ $portalSettings['about_title'] ?? 'Inovação e compromisso com o seu sucesso' }}
                    </h2>
                    <p class="text-slate-600 text-base leading-relaxed">
                        {{ $portalSettings['about_text'] ?? 'Oferecemos soluções de alto padrão tecnológico para atender empresas de todos os portes com confiabilidade e eficiência.' }}
                    </p>
                    <div class="pt-2 flex items-center space-x-6">
                        <div>
                            <span class="block text-3xl font-extrabold text-primary font-mono">100%</span>
                            <span class="text-xs text-slate-500">Personalizável</span>
                        </div>
                        <div class="h-10 w-px bg-slate-300"></div>
                        <div>
                            <span class="block text-3xl font-extrabold text-primary font-mono">24/7</span>
                            <span class="text-xs text-slate-500">Disponibilidade</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg border border-slate-200">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-bold text-slate-800">Painel com Controle de Perfis e Permissões (ACL)</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-bold text-slate-800">Gerenciador Dinâmico de Menus e Páginas</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="font-bold text-slate-800">Captação Automática de Leads e Mensagens</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulário de Contato / Capture Lead -->
    <section id="contato" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-primary text-white rounded-3xl p-8 sm:p-12 shadow-xl relative overflow-hidden">
                <div class="text-center max-w-2xl mx-auto space-y-4 mb-8">
                    <h2 class="text-3xl font-extrabold text-white">
                        {{ $portalSettings['contact_title'] ?? 'Entre em Contato Conosco' }}
                    </h2>
                    <p class="text-slate-300 text-sm">
                        {{ $portalSettings['contact_subtitle'] ?? 'Preencha o formulário e nossa equipe responderá em breve.' }}
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 rounded-xl text-center font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('portal.contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">Seu Nome *</label>
                            <input type="text" name="name" required class="w-full bg-slate-800/80 border border-slate-700 rounded-xl p-3.5 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="Ex: Maria Silva">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">Seu E-mail *</label>
                            <input type="email" name="email" required class="w-full bg-slate-800/80 border border-slate-700 rounded-xl p-3.5 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="seu@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">Telefone / WhatsApp</label>
                            <input type="text" name="phone" class="w-full bg-slate-800/80 border border-slate-700 rounded-xl p-3.5 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="(11) 99999-9999">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">Assunto</label>
                            <input type="text" name="subject" class="w-full bg-slate-800/80 border border-slate-700 rounded-xl p-3.5 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="Dúvidas, orçamentos...">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">Sua Mensagem *</label>
                        <textarea name="message" rows="4" required class="w-full bg-slate-800/80 border border-slate-700 rounded-xl p-3.5 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="Como podemos ajudar você?"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-base rounded-xl transition-all shadow-md">
                        Enviar Mensagem <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-slate-400 border-t border-slate-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-4">
                <span class="text-xl font-extrabold text-white">{{ $portalSettings['portal_title'] ?? 'Core System' }}</span>
                <p class="text-xs leading-relaxed text-slate-400">{{ $portalSettings['footer_about'] ?? 'Solução administrativa genérica e dinâmica.' }}</p>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-bold text-white uppercase tracking-wider">Contato</span>
                <p class="text-xs"><i class="fas fa-map-marker-alt text-amber-500 mr-2"></i>{{ $portalSettings['footer_address'] ?? 'São Paulo, SP' }}</p>
                <p class="text-xs"><i class="fas fa-envelope text-amber-500 mr-2"></i>{{ $portalSettings['footer_email'] ?? 'contato@empresa.com' }}</p>
                <p class="text-xs"><i class="fas fa-phone text-amber-500 mr-2"></i>{{ $portalSettings['footer_phone'] ?? '(11) 9999-9999' }}</p>
            </div>

            <div class="space-y-4">
                <span class="text-xs font-bold text-white uppercase tracking-wider">Redes Sociais</span>
                <div class="flex space-x-4 text-lg text-slate-300">
                    <a href="{{ $portalSettings['url_instagram'] ?? '#' }}" class="hover:text-amber-500"><i class="fab fa-instagram"></i></a>
                    <a href="{{ $portalSettings['url_facebook'] ?? '#' }}" class="hover:text-amber-500"><i class="fab fa-facebook"></i></a>
                    <a href="{{ $portalSettings['url_linkedin'] ?? '#' }}" class="hover:text-amber-500"><i class="fab fa-linkedin"></i></a>
                </div>
                <p class="text-[11px] text-slate-500 pt-4">© {{ date('Y') }} {{ $portalSettings['portal_title'] ?? 'Core System' }}. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
