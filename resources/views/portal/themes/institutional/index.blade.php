<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portalSettings['portal_title'] ?? 'Portal Institucional' }} — Site Institucional</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1c2434',
                        accent: '#f59e0b',
                    },
                    fontFamily: {
                        sans: ['Libre Franklin', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-slate-800 font-sans antialiased">

    <!-- Topbar Institucional -->
    <div class="bg-[#1c2434] text-slate-300 text-xs py-2.5 px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-6">
                <span><i class="fas fa-phone text-amber-500 mr-2"></i>{{ $portalSettings['footer_phone'] ?? '(11) 99999-8888' }}</span>
                <span><i class="fas fa-envelope text-amber-500 mr-2"></i>{{ $portalSettings['footer_email'] ?? 'contato@empresa.com.br' }}</span>
            </div>
            <div class="flex items-center space-x-4">
                <span><i class="fas fa-map-marker-alt text-amber-500 mr-2"></i>{{ $portalSettings['footer_address'] ?? 'São Paulo - SP' }}</span>
                <a href="{{ route('login') }}" class="font-bold text-amber-400 hover:underline">Acesso Restrito / Admin</a>
            </div>
        </div>
    </div>

    <!-- Header / Navbar Principal -->
    <header class="sticky top-0 z-50 bg-white border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3">
                <span class="text-2xl font-black text-[#1c2434] tracking-tight font-serif">
                    {{ $portalSettings['portal_title'] ?? 'Empresa Institucional' }}
                </span>
            </a>

            <nav class="hidden lg:flex items-center space-x-8 text-sm font-bold text-slate-700 uppercase tracking-wider">
                <a href="#home" class="hover:text-amber-600 transition-colors">Início</a>
                <a href="#institucional" class="hover:text-amber-600 transition-colors">A Empresa</a>
                <a href="#servicos" class="hover:text-amber-600 transition-colors">Serviços</a>
                <a href="#diferenciais" class="hover:text-amber-600 transition-colors">Diferenciais</a>
                <a href="#fale-conosco" class="hover:text-amber-600 transition-colors">Fale Conosco</a>
            </nav>

            <a href="#fale-conosco" class="px-6 py-3 bg-[#1c2434] hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition-colors">
                Fazer Orçamento
            </a>
        </div>
    </header>

    <!-- Hero Institucional -->
    <section id="home" class="relative py-24 bg-slate-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80');"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <span class="inline-block px-4 py-1 rounded bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs font-bold uppercase tracking-widest">
                {{ $portalSettings['hero_badge'] ?? 'INSTITUCIONAL & CORPORATIVO' }}
            </span>
            <h1 class="text-4xl sm:text-6xl font-bold font-serif max-w-3xl leading-tight text-white">
                {{ $portalSettings['hero_title'] ?? 'Soluções corporativas completas com credibilidade e inovação' }}
            </h1>
            <p class="text-slate-300 text-lg max-w-2xl font-light">
                {{ $portalSettings['hero_subtitle'] ?? 'Atuamos com excelência para oferecer serviços de alto nível e garantir a máxima satisfação dos nossos parceiros.' }}
            </p>
            <div class="pt-4 flex flex-wrap gap-4">
                <a href="#fale-conosco" class="px-8 py-4 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold rounded-lg uppercase tracking-wider text-xs transition-colors shadow-lg">
                    Entre em Contato
                </a>
                <a href="#institucional" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg uppercase tracking-wider text-xs border border-white/20 transition-colors">
                    Conheça Nossa História
                </a>
            </div>
        </div>
    </section>

    <!-- Quem Somos / A Empresa -->
    <section id="institucional" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-widest font-mono">NOSSA EMPRESA</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#1c2434] font-serif">
                        {{ $portalSettings['about_title'] ?? 'Tradição, Qualidade e Visão de Futuro' }}
                    </h2>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $portalSettings['about_text'] ?? 'Nossa organização se destaca no mercado pela seriedade na execução de projetos e pela constante busca por inovação.' }}
                    </p>
                    <div class="grid grid-cols-2 gap-6 pt-4">
                        <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-sm">
                            <span class="block text-2xl font-bold text-[#1c2434]">Missão</span>
                            <p class="text-xs text-slate-500 mt-1">Entregar valor real e sustentável aos nossos clientes.</p>
                        </div>
                        <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-sm">
                            <span class="block text-2xl font-bold text-[#1c2434]">Visão</span>
                            <p class="text-xs text-slate-500 mt-1">Ser referência em excelência operacional e inovação.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200">
                    <h3 class="text-xl font-bold text-[#1c2434] font-serif mb-6">Nossos Pilares Corporativos</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-amber-500 text-lg mt-0.5"></i>
                            <div>
                                <strong class="text-slate-800 block text-sm">Ética e Transparência</strong>
                                <span class="text-xs text-slate-500">Relacionamentos construídos com confiança e integridade.</span>
                            </div>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-amber-500 text-lg mt-0.5"></i>
                            <div>
                                <strong class="text-slate-800 block text-sm">Foco no Cliente</strong>
                                <span class="text-xs text-slate-500">Soluções sob medida para atender necessidades reais.</span>
                            </div>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-amber-500 text-lg mt-0.5"></i>
                            <div>
                                <strong class="text-slate-800 block text-sm">Segurança & Confiabilidade</strong>
                                <span class="text-xs text-slate-500">Processos padronizados e auditados continuamente.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulário de Contato Institucional -->
    <section id="fale-conosco" class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-3">
                <span class="text-xs font-bold text-amber-600 uppercase tracking-widest font-mono">FALE COM A NOSSA EQUIPE</span>
                <h2 class="text-3xl font-bold text-[#1c2434] font-serif">Solicite Atendimento ou Orçamento</h2>
                <p class="text-slate-500 text-sm">Preencha o formulário abaixo e entraremos em contato o mais breve possível.</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-center font-bold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('portal.contact.submit') }}" method="POST" class="bg-slate-50 p-8 sm:p-10 rounded-2xl border border-slate-200 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nome Completo *</label>
                        <input type="text" name="name" required class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm focus:border-amber-500 focus:outline-none" placeholder="Digite seu nome">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">E-mail *</label>
                        <input type="email" name="email" required class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm focus:border-amber-500 focus:outline-none" placeholder="seu@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Telefone / Celular</label>
                        <input type="text" name="phone" class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm focus:border-amber-500 focus:outline-none" placeholder="(11) 99999-9999">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Assunto de Interesse</label>
                        <input type="text" name="subject" class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm focus:border-amber-500 focus:outline-none" placeholder="Orçamento, Dúvidas...">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Sua Mensagem *</label>
                    <textarea name="message" rows="4" required class="w-full bg-white border border-slate-300 rounded-lg p-3 text-sm focus:border-amber-500 focus:outline-none" placeholder="Escreva os detalhes da sua solicitação..."></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-[#1c2434] hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-colors">
                    Enviar Mensagem Institucional
                </button>
            </form>
        </div>
    </section>

    <!-- Footer Institucional -->
    <footer class="bg-[#1c2434] text-slate-400 py-12 border-t border-slate-800 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="text-xl font-bold font-serif text-white">{{ $portalSettings['portal_title'] ?? 'Portal Institucional' }}</span>
            <p class="text-xs text-slate-400">{{ $portalSettings['footer_address'] ?? 'São Paulo - SP' }} | Tel: {{ $portalSettings['footer_phone'] ?? '(11) 99999-8888' }}</p>
            <p class="text-xs text-slate-500">© {{ date('Y') }} Todos os direitos reservados.</p>
        </div>
    </footer>
</body>
</html>
