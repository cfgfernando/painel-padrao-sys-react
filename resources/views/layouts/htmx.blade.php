<title>{{ $systemSettings['system_name'] ?? config('app.name', 'Painel') }} — @yield('title', 'Dashboard')</title>

<div id="main-content" class="p-6 md:p-10 max-w-[1600px] mx-auto w-full transition-opacity duration-300 flex flex-col min-h-[calc(100vh-64px)]"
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

@stack('modals')
@stack('scripts')
