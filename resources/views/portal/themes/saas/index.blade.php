<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portalSettings['portal_title'] ?? 'SaaS Platform' }} — Otimize a Gestão da Sua Plataforma</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        accent: {
                            DEFAULT: '#6366f1',
                            hover: '#4f46e5',
                        }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header SaaS -->
    <header class="sticky top-0 z-50 bg-slate-900/80 backdrop-blur-lg border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center font-extrabold text-white text-xl shadow-lg">
                    <i class="fas fa-bolt"></i>
                </div>
                <span class="text-xl font-black text-white tracking-tight">
                    {{ $portalSettings['portal_title'] ?? 'SaaS Core' }}
                </span>
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-400">
                <a href="#funcionalidades" class="hover:text-white transition-colors">Funcionalidades</a>
                <a href="#beneficios" class="hover:text-white transition-colors">Benefícios</a>
                <a href="#precos" class="hover:text-white transition-colors">Planos</a>
                <a href="#contato" class="hover:text-white transition-colors">Contato</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-300 text-sm font-semibold hover:bg-slate-800 transition-colors">
                    Entrar no Painel
                </a>
                <a href="#contato" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold shadow-lg shadow-indigo-500/20 transition-all">
                    Experimentar Grátis
                </a>
            </div>
        </div>
    </header>

    <!-- Hero SaaS com Mockup -->
    <section class="py-20 lg:py-32 relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 uppercase tracking-widest mb-6">
                <i class="fas fa-sparkles"></i> PLATAFORMA SAAS PRONTA & ESCALÁVEL
            </span>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight max-w-4xl mx-auto leading-tight mb-6">
                {{ $portalSettings['hero_title'] ?? 'Gerencie sua plataforma digital com máxima performance' }}
            </h1>

            <p class="text-slate-400 text-lg sm:text-xl max-w-2xl mx-auto mb-10">
                {{ $portalSettings['hero_subtitle'] ?? 'Painel administrativo avançado com gestão de usuários, roles, permissões e formulários de conversão.' }}
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-16">
                <a href="#contato" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold rounded-2xl shadow-xl shadow-indigo-600/30 transition-all">
                    Começar Agora Grátis
                </a>
                <a href="{{ route('login') }}" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold rounded-2xl border border-slate-700 transition-colors">
                    Ver Demonstração
                </a>
            </div>

            <!-- Preview/Mockup da Interface -->
            <div class="relative max-w-5xl mx-auto rounded-3xl p-3 bg-gradient-to-b from-slate-700 to-slate-800/40 border border-slate-700 shadow-2xl">
                <div class="bg-slate-950 rounded-2xl overflow-hidden p-6 text-left border border-slate-800">
                    <div class="flex items-center space-x-2 mb-4 border-b border-slate-800 pb-3">
                        <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                        <span class="text-xs text-slate-500 font-mono ml-4">dashboard.suaempresa.com.br</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 bg-slate-900 rounded-xl border border-slate-800">
                            <span class="text-xs text-slate-400 uppercase font-mono">Leads Capturados</span>
                            <span class="block text-2xl font-black text-white mt-1">1.248</span>
                        </div>
                        <div class="p-4 bg-slate-900 rounded-xl border border-slate-800">
                            <span class="text-xs text-slate-400 uppercase font-mono">Usuários Ativos</span>
                            <span class="block text-2xl font-black text-indigo-400 mt-1">452</span>
                        </div>
                        <div class="p-4 bg-slate-900 rounded-xl border border-slate-800">
                            <span class="text-xs text-slate-400 uppercase font-mono">Uptime do Sistema</span>
                            <span class="block text-2xl font-black text-emerald-400 mt-1">99.98%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Funcionalidades -->
    <section id="funcionalidades" class="py-20 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-black text-white">Recursos Desenvolvidos para Escala</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-slate-900 border border-slate-800 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center text-xl">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Controle Multiusuário (ACL)</h3>
                    <p class="text-slate-400 text-sm">Gerencie permissões individuais e papéis para membros da sua equipe.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-900 border border-slate-800 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl">
                        <i class="fas fa-bars"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Menus Drag-and-Drop</h3>
                    <p class="text-slate-400 text-sm">Personalize os links e categorias da barra lateral diretamente no admin.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-900 border border-slate-800 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xl">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Motor de Leads</h3>
                    <p class="text-slate-400 text-sm">Receba e responda mensagens dos seus visitantes com notificações instantâneas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Form CTA SaaS -->
    <section id="contato" class="py-20 bg-slate-900 border-t border-slate-800">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-gradient-to-br from-indigo-950 to-slate-900 p-8 sm:p-12 rounded-3xl border border-indigo-500/30 text-center space-y-6">
                <h2 class="text-3xl font-black text-white">Solicite sua Demonstração</h2>
                <p class="text-slate-300 text-sm">Fale com nossos especialistas e comece a usar em menos de 5 minutos.</p>

                @if(session('success'))
                    <div class="p-4 bg-emerald-500/20 border border-emerald-500 text-emerald-300 rounded-xl font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('portal.contact.submit') }}" method="POST" class="space-y-4 text-left">
                    @csrf
                    <div>
                        <input type="text" name="name" required placeholder="Seu Nome Completo *" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="Seu E-mail Corporativo *" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <textarea name="message" rows="3" required placeholder="Conte-nos sobre o seu projeto..." class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white focus:outline-none focus:border-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold rounded-xl shadow-lg transition-all">
                        Enviar Pedido de Demonstração
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="py-8 bg-slate-950 text-center text-xs text-slate-500 border-t border-slate-900">
        © {{ date('Y') }} {{ $portalSettings['portal_title'] ?? 'SaaS Platform' }}. Todos os direitos reservados.
    </footer>
</body>
</html>
