<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portalSettings['portal_title'] ?? 'Estúdio & Agência' }} — Design & Tecnologia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#09090b', accent: '#f59e0b' },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased selection:bg-amber-500 selection:text-black">

    <header class="py-8 px-6 max-w-7xl mx-auto flex items-center justify-between">
        <a href="/" class="text-xl font-extrabold tracking-tighter text-white">
            {{ $portalSettings['portal_title'] ?? 'STUDIO.' }}
        </a>

        <div class="flex items-center space-x-6">
            <a href="#contato" class="text-xs font-bold uppercase tracking-widest text-zinc-400 hover:text-white transition-colors">Contato</a>
            <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-bold bg-zinc-900 border border-zinc-800 rounded-full hover:bg-zinc-800 transition-colors">Painel Admin</a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-20 lg:py-32 space-y-24">
        <!-- Hero Minimal -->
        <div class="space-y-8">
            <span class="text-xs font-mono uppercase text-amber-500 tracking-widest">// {{ $portalSettings['hero_badge'] ?? 'DESIGN & TECNOLOGIA' }}</span>
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-none">
                {{ $portalSettings['hero_title'] ?? 'Criando experiências digitais com precisão e clareza.' }}
            </h1>
            <p class="text-zinc-400 text-lg sm:text-xl font-light max-w-2xl leading-relaxed">
                {{ $portalSettings['hero_subtitle'] ?? 'Projetamos soluções intuitivas e sistemas escaláveis para negócios modernos.' }}
            </p>
        </div>

        <!-- Form de Contato Minimalista -->
        <div id="contato" class="pt-12 border-t border-zinc-900 space-y-8">
            <div class="space-y-2">
                <span class="text-xs font-mono uppercase text-amber-500 tracking-widest">// INICIE UM PROJETO</span>
                <h2 class="text-2xl font-bold text-white">Entre em Contato</h2>
            </div>

            @if(session('success'))
                <div class="p-4 bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('portal.contact.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <input type="text" name="name" required placeholder="Nome Completo *" class="w-full bg-zinc-900 border-b border-zinc-800 p-4 text-white placeholder-zinc-500 focus:outline-none focus:border-amber-500">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="E-mail *" class="w-full bg-zinc-900 border-b border-zinc-800 p-4 text-white placeholder-zinc-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <textarea name="message" rows="3" required placeholder="Sua Mensagem / Projeto *" class="w-full bg-zinc-900 border-b border-zinc-800 p-4 text-white placeholder-zinc-500 focus:outline-none focus:border-amber-500"></textarea>
                </div>

                <button type="submit" class="px-8 py-4 bg-amber-500 hover:bg-amber-400 text-zinc-950 font-extrabold text-xs uppercase tracking-widest rounded-full transition-all">
                    Enviar Mensagem <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </main>

    <footer class="py-12 border-t border-zinc-900 text-center text-xs text-zinc-600 font-mono">
        © {{ date('Y') }} {{ $portalSettings['portal_title'] ?? 'STUDIO.' }} — Todos os direitos reservados.
    </footer>
</body>
</html>
