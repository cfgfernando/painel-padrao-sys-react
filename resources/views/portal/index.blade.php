@extends('layouts.portal')
@section('title', 'Heritage & Precise Care')
@section('description', 'Barbearia Peregrinos — O refúgio do homem moderno. Serviços premium de barbearia clássica, grooming artesanal e sorteios exclusivos.')

@section('content')
{{-- ==================== HERO SECTION ==================== --}}
<section class="relative min-h-screen flex items-center justify-center pt-20 md:pt-0" id="home">
    <div class="absolute inset-0 z-0">
        <img alt="Heritage Barbershop Interior" class="w-full h-full object-cover" src="{{ asset($settings['hero_image']->value ?? 'images/portal/hero.jpg') }}">
        <div class="absolute inset-0 bg-gradient-to-b from-[#121412]/90 via-[#121412]/70 to-[#121412]"></div>
    </div>
    <div class="dust-container" id="hero-dust"></div>
    <div class="relative z-20 max-w-[1280px] mx-auto px-6 md:px-12 py-32 md:py-0 w-full">
        <div class="max-w-3xl">
            <p class="font-mono text-[11px] text-[#f2ca50] font-bold tracking-[0.5em] uppercase mb-8 fade-reveal">{{ $settings['hero_badge']->value ?? 'EST. 2020 — SÃO PAULO' }}</p>
            <h1 class="font-headline text-5xl md:text-7xl lg:text-8xl text-[#F4F3EF] leading-[0.95] mb-8 fade-reveal" style="transition-delay: 200ms">
                {{ $settings['hero_title_line1']->value ?? 'Heritage &' }}<br>{{ $settings['hero_title_line2']->value ?? 'Precise' }} <em class="text-[#f2ca50] not-italic">{{ $settings['hero_title_italic']->value ?? 'Care' }}</em>
            </h1>
            <p class="text-[#d0c5af] text-lg md:text-xl max-w-xl leading-relaxed mb-12 fade-reveal" style="transition-delay: 400ms">
                {{ $settings['hero_subtitle']->value ?? 'Onde a arte do ofício encontra a excelência dos detalhes. O refúgio definitivo do homem moderno.' }}
            </p>
            <div class="flex flex-wrap gap-4 fade-reveal" style="transition-delay: 600ms">
                <a href="{{ $settings['hero_btn1_link']->value ?? '#services' }}" class="px-10 py-4 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-[16px] btn-press">
                    {{ $settings['hero_btn1_text']->value ?? 'EXPLORAR' }}
                </a>
                <a href="{{ $settings['hero_btn2_link']->value ?? '#transparency' }}" class="px-10 py-4 border border-[#f2ca50]/30 text-[#f2ca50] font-bold tracking-[0.3em] uppercase text-sm hover:bg-[#f2ca50]/10 transition-all rounded-[16px] btn-press">
                    {{ $settings['hero_btn2_text']->value ?? 'THE VAULT' }}
                </a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 z-20 hidden md:flex flex-col items-center gap-3 animate-bounce">
        <span class="text-[#d0c5af]/40 text-[9px] font-bold tracking-[0.3em] uppercase">Scroll</span>
        <svg class="w-5 h-10 text-[#f2ca50]/40" viewBox="0 0 20 40" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="1" width="18" height="38" rx="9"/><line x1="10" y1="8" x2="10" y2="16"/></svg>
    </div>
</section>

{{-- ==================== SERVICES SECTION ==================== --}}
<section class="py-24 md:py-32 bg-[#121412]" id="services">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        <div class="flex items-center gap-8 mb-16 fade-reveal">
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
            <h2 class="text-[#d0c5af] font-bold tracking-[0.4em] uppercase text-[12px] whitespace-nowrap">{{ $settings['section_services_title']->value ?? 'SIGNATURE SERVICES' }}</h2>
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
        </div>

        @if(isset($services) && $services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $index => $service)
            <div class="fade-reveal gold-border-gradient rounded-[20px] overflow-hidden group hover:shadow-[0_0_40px_rgba(242,202,80,0.08)] transition-all duration-500" style="transition-delay: {{ $index * 100 }}ms">
                <div class="bg-[#1f201e] p-8 md:p-10 h-full flex flex-col rounded-[19px]">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-12 h-12 rounded-full bg-[#f2ca50]/10 flex items-center justify-center text-[#f2ca50]">
                            <span class="material-symbols-outlined text-xl">content_cut</span>
                        </div>
                        <span class="font-mono text-[10px] text-[#d0c5af]/40 tracking-widest uppercase">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="font-headline text-2xl text-[#F4F3EF] mb-3">{{ $service->name }}</h3>
                    <p class="text-[#d0c5af] text-sm leading-relaxed flex-1">{{ $service->description ?? 'Serviço premium de barbearia artesanal.' }}</p>
                    <div class="mt-8 pt-6 border-t border-white/5 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="text-[#f2ca50] font-headline text-2xl font-bold">{{ $service->formatted_price }}</span>
                            <span class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest">{{ $service->formatted_duration }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-16 fade-reveal">
            <button onclick="document.getElementById('servicesProductsModal').classList.remove('hidden'); document.getElementById('modalTitle').innerText = 'Todos os Serviços'; document.getElementById('modalContent').innerHTML = '<div class=\'text-center text-[#f2ca50] py-10\'>Carregando...</div>';" hx-get="{{ route('portal.services') }}" hx-target="#modalContent" hx-swap="innerHTML" class="inline-flex items-center gap-2 text-[#f2ca50] font-bold tracking-[0.2em] uppercase text-sm hover:translate-x-2 transition-transform cursor-pointer">
                VER TODOS OS SERVIÇOS <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </div>
        @else
        <div class="text-center py-16">
            <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum serviço cadastrado.</p>
        </div>
        @endif
    </div>
</section>

{{-- ==================== PROFESSIONALS (OS ARTÍFICES) ==================== --}}
<section class="py-24 md:py-32 bg-[#0d0f0d]" id="professionals">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        <div class="flex items-center gap-8 mb-16 fade-reveal">
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
            <h2 class="text-[#d0c5af] font-bold tracking-[0.4em] uppercase text-[12px] whitespace-nowrap">{{ $settings['section_professionals_title']->value ?? 'OS ARTÍFICES' }}</h2>
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($professionals ?? [] as $index => $barber)
            <div class="fade-reveal group" style="transition-delay: {{ $index * 100 }}ms">
                <div class="aspect-[3/4] rounded-xl overflow-hidden mb-6 relative">
                    <img alt="{{ $barber->name }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105" src="{{ $barber->image_path ? asset($barber->image_path) : asset('images/portal/barber1.jpg') }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121412]/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>
                <h3 class="font-headline text-lg md:text-xl text-[#F4F3EF] group-hover:text-[#f2ca50] transition-colors">{{ $barber->name }}</h3>
                <p class="font-mono text-[10px] text-[#d0c5af]/50 tracking-[0.2em] uppercase mt-2">{{ $barber->role }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== GROOMING & CARE (PRODUCTS) ==================== --}}
<section class="py-24 md:py-32 bg-[#121412]" id="products">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        <div class="flex items-center gap-8 mb-16 fade-reveal">
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
            <h2 class="text-[#d0c5af] font-bold tracking-[0.4em] uppercase text-[12px] whitespace-nowrap">{{ $settings['section_products_title']->value ?? 'GROOMING & CARE' }}</h2>
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
        </div>

        @if(isset($products) && $products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $index => $product)
            @php $img = 'product' . (($index % 3) + 1) . '.jpg'; @endphp
            <div class="fade-reveal glass-panel rounded-[20px] overflow-hidden group hover:border-[#f2ca50]/20 transition-all duration-500" style="transition-delay: {{ $index * 100 }}ms">
                <div class="aspect-[4/3] overflow-hidden">
                    <img alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="{{ asset('images/portal/' . $img) }}">
                </div>
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-4">
                        @php $color = $product->stock_status_color ?? 'amber'; @endphp
                        <span class="font-mono text-[9px] tracking-[0.2em] uppercase font-bold px-3 py-1 rounded-full border
                            {{ $color === 'green' ? 'bg-green-500/10 text-green-400 border-green-500/20' :
                               ($color === 'red' ? 'bg-red-500/10 text-red-400 border-red-500/20' :
                               'bg-[#f2ca50]/10 text-[#f2ca50] border-[#f2ca50]/20') }}">
                            {{ $product->stock_status_label ?? 'HERITAGE' }}
                        </span>
                    </div>
                    <h3 class="font-headline text-xl text-[#F4F3EF] mb-2">{{ $product->name }}</h3>
                    <p class="text-[#d0c5af] text-sm leading-relaxed mb-6">{{ $product->description ?? '' }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-[#f2ca50] font-headline text-2xl font-bold">{{ $product->formatted_price }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-16 fade-reveal">
            <button onclick="document.getElementById('servicesProductsModal').classList.remove('hidden'); document.getElementById('modalTitle').innerText = 'Coleção Completa'; document.getElementById('modalContent').innerHTML = '<div class=\'text-center text-[#f2ca50] py-10\'>Carregando...</div>';" hx-get="{{ route('portal.products') }}" hx-target="#modalContent" hx-swap="innerHTML" class="inline-flex items-center gap-2 text-[#f2ca50] font-bold tracking-[0.2em] uppercase text-sm hover:translate-x-2 transition-transform cursor-pointer">
                VER TODA A COLEÇÃO <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </div>
        @else
        <div class="text-center py-16">
            <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum produto cadastrado.</p>
        </div>
        @endif
    </div>
</section>

{{-- ==================== RAFFLE / SORTEIO DO MÊS ==================== --}}
@if(isset($activeRaffle) && $activeRaffle)
<section class="py-24 md:py-32 bg-[#0d0f0d]" id="raffle">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        <div class="flex items-center gap-8 mb-16 fade-reveal">
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
            <h2 class="text-[#d0c5af] font-bold tracking-[0.4em] uppercase text-[12px] whitespace-nowrap">SORTEIO EXCLUSIVO</h2>
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
        </div>

        <div class="gold-border-gradient rounded-[24px] overflow-hidden fade-reveal">
            <div class="bg-[#1f201e] rounded-[23px] grid grid-cols-1 lg:grid-cols-2 gap-0">
                <div class="aspect-[4/3] lg:aspect-auto overflow-hidden">
                    <img alt="Prêmio do Sorteio" class="w-full h-full object-cover" src="{{ $activeRaffle->image_path ? asset('storage/' . $activeRaffle->image_path) : asset('images/portal/raffle.jpg') }}">
                </div>
                <div class="p-10 md:p-16 flex flex-col justify-center">
                    <span class="font-mono text-[10px] text-[#f2ca50] font-bold tracking-[0.5em] uppercase mb-4">CAMPANHA ATIVA</span>
                    <h3 class="font-headline text-3xl md:text-4xl text-[#F4F3EF] mb-4">{{ $activeRaffle->title }}</h3>
                    <p class="text-[#d0c5af] text-lg mb-2">Prêmio: <span class="text-[#f2ca50] font-bold">{{ $activeRaffle->prize_name }}</span></p>
                    @if($activeRaffle->prize_description)
                        <p class="text-[#d0c5af]/70 text-sm mb-8">{{ $activeRaffle->prize_description }}</p>
                    @else
                        <div class="mb-8"></div>
                    @endif
                    <div class="grid grid-cols-2 gap-6 mb-10">
                        <div>
                            <p class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest uppercase mb-2">Início</p>
                            <p class="text-[#F4F3EF] font-bold font-mono text-sm">{{ $activeRaffle->starts_at ? $activeRaffle->starts_at->format('d/m/Y') : '--' }}</p>
                        </div>
                        <div>
                            <p class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest uppercase mb-2">Encerramento</p>
                            <p class="text-[#F4F3EF] font-bold font-mono text-sm">{{ $activeRaffle->ends_at ? $activeRaffle->ends_at->format('d/m/Y') : '--' }}</p>
                        </div>
                        @if($activeRaffle->draw_scheduled_at)
                        <div class="col-span-2 mt-2 pt-4 border-t border-[#f2ca50]/10">
                            <p class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest uppercase mb-2">Sorteio Previsto</p>
                            <p class="text-[#f2ca50] font-bold font-mono text-sm">{{ $activeRaffle->draw_scheduled_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @endif
                    </div>
                    <button onclick="document.getElementById('ticketsModal').classList.remove('hidden')" class="inline-flex items-center justify-center px-8 py-4 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-[16px] btn-press self-start">
                        CONSULTAR BILHETES
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ==================== THE VAULT (TRANSPARÊNCIA) ==================== --}}
<section class="py-24 md:py-32 relative bg-[#0d0f0d] overflow-hidden" id="transparency">
    <div class="dust-container" id="vault-dust"></div>
    <div class="max-w-[1280px] mx-auto px-6 md:px-12 grid grid-cols-1 lg:grid-cols-12 gap-20 items-center relative z-10">
        <div class="lg:col-span-5 fade-reveal">
            <span class="text-[#f2ca50] font-bold tracking-[0.4em] uppercase text-[12px] block mb-4">{{ $settings['vault_subtitle']->value ?? 'VIRTUE & VERITY' }}</span>
            <h2 class="font-headline text-4xl md:text-5xl text-[#F4F3EF] mb-8">{{ $settings['vault_title']->value ?? 'The Vault' }}</h2>
            <p class="text-[#d0c5af] text-lg mb-12 leading-relaxed">{{ $settings['vault_text']->value ?? 'Sua jornada gravada em registros imutáveis. Transparência absoluta em nossos protocolos de atendimento e sorteios exclusivos para membros.' }}</p>
            <div class="space-y-6">
                <div class="flex items-center gap-6 p-6 glass-panel rounded-xl border-l-4 border-l-[#f2ca50]">
                    <svg class="w-8 h-8 text-[#f2ca50] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                    <div>
                        <h4 class="font-bold text-[#F4F3EF] text-sm tracking-wide uppercase">Protocolo de Auditoria</h4>
                        <p class="text-[#d0c5af] text-sm">Validamos cada registro via SHA256 para garantir a integridade dos dados.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-7 fade-reveal" style="transition-delay: 200ms">
            <div class="gold-border-gradient p-[1px] rounded-[24px] shadow-2xl relative overflow-hidden" id="vault-container">
                <div class="bg-[#1f201e] p-10 md:p-14 rounded-[23px] relative">
                    <div class="scanning-line"></div>
                    <div class="flex items-center justify-between mb-10">
                        <h3 class="font-headline text-3xl text-[#f2ca50] flex items-center gap-4">
                            Decifrar Registros
                            <svg class="w-6 h-6 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </h3>
                        <div class="flex gap-2">
                            <div class="w-2 h-2 rounded-full bg-[#f2ca50] shadow-[0_0_10px_#f2ca50]"></div>
                            <div class="w-2 h-2 rounded-full bg-[#f2ca50]/20"></div>
                            <div class="w-2 h-2 rounded-full bg-[#f2ca50]/20"></div>
                        </div>
                    </div>
                    <form onsubmit="document.getElementById('servicesProductsModal').classList.remove('hidden'); document.getElementById('modalTitle').innerText = 'Consulta de Registros'; document.getElementById('modalContent').innerHTML = '<div class=\'text-center text-[#f2ca50] py-10\'>Analisando registros via SHA256...</div>';" hx-post="{{ route('portal.tickets') }}" hx-target="#modalContent" hx-swap="innerHTML" class="space-y-8">
                        @csrf
                        <div class="flex gap-1 bg-black/20 p-1 rounded-xl">
                            <button type="button" id="tab-phone-vault"
                                class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-active-vault"
                                onclick="switchTabVault('phone')">
                                📱 Celular
                            </button>
                            <button type="button" id="tab-cpf-vault"
                                class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-inactive-vault"
                                onclick="switchTabVault('cpf')">
                                🗒️ CPF
                            </button>
                        </div>
                        <div class="relative">
                            <label id="search-label-vault" class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Número de Celular</label>
                            <input id="ticket-search-vault" type="text" name="phone" inputmode="numeric"
                                placeholder="(XX) XXXXX-XXXX"
                                class="w-full bg-transparent border border-[#d0c5af]/15 px-6 py-5 text-xl font-mono text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all tracking-wider rounded-xl placeholder:text-[#d0c5af]/20" required>
                            <p id="search-hint-vault" class="mt-2 text-[10px] text-[#d0c5af]/40 font-mono tracking-widest">INFORME O CELULAR COM DDD PARA CONSULTAR</p>
                        </div>
                        <button type="submit" class="w-full px-8 py-5 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-[16px] btn-press flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 21l-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/></svg>
                            INICIAR CONSULTA
                        </button>
                    </form>
                    <div class="mt-12 pt-10 border-t border-white/5 grid grid-cols-2 gap-8 font-mono">
                        <div>
                            <span class="text-[#d0c5af]/50 text-[10px] uppercase tracking-widest block mb-2">Status do Nó</span>
                            <span class="text-[#f2ca50] font-bold text-sm">OPERACIONAL</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[#d0c5af]/50 text-[10px] uppercase tracking-widest block mb-2">Última Sincronia</span>
                            <span class="text-[#F4F3EF] font-bold text-sm">2 SEC AGO</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('modals')
{{-- ==================== MODAL DINÂMICO (HTMX) ==================== --}}
<div id="servicesProductsModal" class="fixed inset-0 z-[200] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-[#0d0f0d]/90 backdrop-blur-md" onclick="document.getElementById('servicesProductsModal').classList.add('hidden')"></div>
    <div class="gold-border-gradient rounded-[24px] relative z-10 w-full max-w-4xl max-h-[90vh] flex flex-col animate-reveal-up">
        <div class="bg-[#1f201e] p-8 rounded-[23px] flex flex-col h-full overflow-hidden max-h-[88vh]">
            <div class="flex justify-between items-center mb-6 pb-6 border-b border-[#d0c5af]/10">
                <h3 class="font-headline text-3xl text-[#F4F3EF] truncate pr-4" id="modalTitle"></h3>
                <button type="button" onclick="document.getElementById('servicesProductsModal').classList.add('hidden')" class="text-[#d0c5af] hover:text-[#f2ca50] hover:bg-white/5 transition-colors cursor-pointer p-2 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">close</span>
                </button>
            </div>
            <div id="modalContent" class="overflow-y-auto custom-scrollbar flex-1 -mx-2 px-2 pb-4">
                <!-- Conteúdo carregado via HTMX -->
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL DINÂMICO (BILHETES) ==================== --}}
<div id="ticketsModal" class="fixed inset-0 z-[200] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-[#0d0f0d]/90 backdrop-blur-md" onclick="document.getElementById('ticketsModal').classList.add('hidden')"></div>
    <div class="gold-border-gradient rounded-[24px] relative z-10 w-full max-w-2xl max-h-[90vh] flex flex-col animate-reveal-up">
        <div class="bg-[#1f201e] p-8 rounded-[23px] flex flex-col h-full overflow-hidden max-h-[88vh]">
            <div class="flex justify-between items-center mb-6 pb-6 border-b border-[#d0c5af]/10">
                <h3 class="font-headline text-3xl text-[#F4F3EF] truncate pr-4">Consulta de Registros</h3>
                <button type="button" onclick="document.getElementById('ticketsModal').classList.add('hidden')" class="text-[#d0c5af] hover:text-[#f2ca50] hover:bg-white/5 transition-colors cursor-pointer p-2 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">close</span>
                </button>
            </div>
            <div class="overflow-y-auto custom-scrollbar flex-1 -mx-2 px-2 pb-4">
                <form id="ticketsModalForm" onsubmit="document.getElementById('ticketsModalContent').innerHTML = '<div class=\'text-center text-[#f2ca50] py-10\'>Analisando registros via SHA256...</div>'; document.getElementById('ticketsModalForm').style.display='none';" hx-post="{{ route('portal.tickets') }}" hx-target="#ticketsModalContent" hx-swap="innerHTML" class="space-y-8">
                    @csrf
                    <div class="flex gap-1 bg-black/20 p-1 rounded-xl">
                        <button type="button" id="tab-phone-modal"
                            class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-active-modal"
                            onclick="switchTabModal('phone')">
                            📱 Celular
                        </button>
                        <button type="button" id="tab-cpf-modal"
                            class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-inactive-modal"
                            onclick="switchTabModal('cpf')">
                            🗒️ CPF
                        </button>
                    </div>
                    <div class="relative">
                        <label id="search-label-modal" class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Número de Celular</label>
                        <input id="ticket-search-modal" type="text" name="phone" inputmode="numeric"
                            placeholder="(XX) XXXXX-XXXX"
                            class="w-full bg-transparent border border-[#d0c5af]/15 px-6 py-5 text-xl font-mono text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all tracking-wider rounded-xl placeholder:text-[#d0c5af]/20" required>
                        <p id="search-hint-modal" class="mt-2 text-[10px] text-[#d0c5af]/40 font-mono tracking-widest">INFORME O CELULAR COM DDD PARA CONSULTAR</p>
                    </div>
                    <button type="submit" class="w-full px-8 py-5 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-[16px] btn-press flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 21l-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/></svg>
                        INICIAR CONSULTA
                    </button>
                </form>
                <div id="ticketsModalContent"></div>
                <button type="button" onclick="document.getElementById('ticketsModalContent').innerHTML=''; document.getElementById('ticketsModalForm').style.display='block'; document.getElementById('ticketsModalForm').reset();" class="mt-4 w-full px-4 py-3 border border-[#d0c5af]/20 text-[#d0c5af] font-mono text-[10px] uppercase tracking-widest rounded-xl hover:bg-white/5 transition-colors" style="display: none;" id="ticketsModalResetBtn">Nova Consulta</button>
            </div>
            <script>
                document.body.addEventListener('htmx:afterSwap', function(evt) {
                    if (evt.detail.target.id === 'ticketsModalContent') {
                        document.getElementById('ticketsModalResetBtn').style.display = 'block';
                    }
                });
            </script>
        </div>
    </div>
</div>
@endsection

{{-- ==================== GALERIA DE LEGADOS ==================== --}}
<section class="py-24 md:py-32 bg-[#121412]" id="raffle-gallery">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12">
        <div class="flex items-center justify-center gap-8 mb-16 fade-reveal">
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
            <h2 class="text-[#d0c5af] font-bold tracking-[0.4em] uppercase text-[12px] whitespace-nowrap">GALERIA DE LEGADOS</h2>
            <div class="h-[1px] flex-1 bg-[#f2ca50]/10"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['date' => 'JULHO 2024', 'prize' => 'Relógio Heritage \'45', 'winner' => 'Leonardo S. Silva', 'hash' => 'ae89...f012', 'img' => 'winner1.jpg'],
                ['date' => 'JUNHO 2024', 'prize' => 'Kit Navalha Ouro 24k', 'winner' => 'Márcio Antunes', 'hash' => '3f9c...b4d1', 'img' => 'winner2.jpg'],
                ['date' => 'MAIO 2024', 'prize' => 'Degustação Macallan 18', 'winner' => 'Victor Fontana', 'hash' => '88a1...22c7', 'img' => 'winner3.jpg'],
            ] as $index => $legacy)
            <div class="fade-reveal bg-[#1f201e] border border-white/5 rounded-xl overflow-hidden flex flex-col group" style="transition-delay: {{ $index * 100 }}ms">
                <div class="aspect-video overflow-hidden">
                    <img alt="Ganhador {{ $legacy['winner'] }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" src="{{ asset('images/portal/' . $legacy['img']) }}">
                </div>
                <div class="p-8 flex flex-col gap-6">
                    <div class="space-y-2">
                        <span class="font-mono text-[10px] text-[#f2ca50] font-bold tracking-widest uppercase">{{ $legacy['date'] }}</span>
                        <h3 class="font-headline text-2xl text-[#F4F3EF]">{{ $legacy['prize'] }}</h3>
                        <p class="text-[#d0c5af] text-lg">Ganhador: {{ $legacy['winner'] }}</p>
                    </div>
                    <div class="pt-6 border-t border-white/5 flex justify-between items-center">
                        <div class="flex items-center gap-2 text-[#d0c5af]/40">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span class="font-mono text-[10px] tracking-widest uppercase">{{ $legacy['hash'] }}</span>
                        </div>
                        <span class="font-bold tracking-[0.2em] uppercase text-[10px] text-[#f2ca50]">AUDITADO</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== UM LEGADO DE ESTILO (HISTÓRIA) ==================== --}}
<section class="py-24 md:py-32 bg-[#121412] overflow-hidden" id="history">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        <div class="relative fade-reveal">
            <div class="relative aspect-square rounded-none overflow-hidden">
                <img alt="Sophisticated Gentleman" class="w-full h-full object-cover" src="{{ asset($settings['history_image']->value ?? 'images/portal/winner3.jpg') }}">
            </div>
            <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 md:translate-x-0 md:left-auto md:right-0 p-8 bg-[#0d0f0d]/90 backdrop-blur-md border border-[#f2ca50]/20 rounded-none max-w-xs shadow-2xl z-10">
                <p class="font-headline italic text-[#F4F3EF] text-2xl leading-relaxed">
                    "{{ $settings['history_quote']->value ?? 'A elegância é a única beleza que nunca desaparece.' }}"
                </p>
                <div class="absolute inset-0 border border-[#f2ca50]/10 pointer-events-none"></div>
            </div>
        </div>
        <div class="fade-reveal" style="transition-delay: 200ms">
            <span class="text-[#f2ca50] font-bold tracking-widest uppercase text-[12px] block mb-4">{{ $settings['history_badge']->value ?? 'NOSSA PEREGRINAÇÃO' }}</span>
            <h2 class="font-headline text-4xl md:text-5xl text-[#F4F3EF] mb-8">{{ $settings['history_title']->value ?? 'Um Legado de Estilo' }}</h2>
            <div class="space-y-6 text-[#d0c5af] text-lg leading-relaxed">
                <p>{{ $settings['history_text1']->value ?? 'Fundada sobre os pilares da tradição europeia, a Barbearia Peregrinos nasceu de uma busca incessante pela excelência no ofício da barbearia clássica.' }}</p>
                <p>{{ $settings['history_text2']->value ?? 'Cada cadeira em nosso espaço conta uma história de precisão. Não apenas cortamos cabelos; preservamos uma herança de cuidado masculino que atravessa gerações, oferecendo um refúgio de calma e sofisticação no coração da cidade.' }}</p>
            </div>
            <a class="inline-flex items-center gap-2 mt-10 text-[#f2ca50] font-bold tracking-[0.2em] uppercase text-sm hover:translate-x-2 transition-transform group" href="{{ route('portal.history') }}">
                CONHEÇA NOSSA HISTÓRIA <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ==================== CTA FINAL ==================== --}}
<section class="py-24 bg-[#f2ca50] relative overflow-hidden" id="cta-journey">
    <div class="max-w-[1280px] mx-auto px-6 py-20 flex flex-col items-center justify-center text-center relative z-20">
        <h2 class="font-headline text-4xl md:text-6xl text-[#121412] font-bold mb-6 fade-reveal">
            {{ $settings['cta_title']->value ?? 'Sua próxima jornada começa aqui.' }}
        </h2>
        <p class="text-[#6b5500] text-lg md:text-xl mb-12 max-w-2xl mx-auto fade-reveal" style="transition-delay: 100ms">
            {{ $settings['cta_subtitle']->value ?? 'Reserve seu horário e descubra por que somos o destino preferido dos cavalheiros que não aceitam nada menos que a perfeição.' }}
        </p>
        <a href="{{ $settings['cta_button_link']->value ?? '#' }}" target="_blank" class="fade-reveal inline-block px-12 py-5 font-bold tracking-[0.3em] uppercase bg-[#121412] text-[#f2ca50] hover:bg-[#1f201e] transition-all shadow-2xl rounded-[16px] text-sm btn-press" style="transition-delay: 200ms">
            {{ $settings['cta_button_text']->value ?? 'RESERVAR AGORA' }}
        </a>
    </div>
</section>

@if (session('success'))
<div id="successModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#121412]/80 backdrop-blur-md transition-opacity duration-300">
    <div class="bg-[#1f201e] border border-[#f2ca50]/30 p-8 rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 opacity-0 transition-all duration-300 relative text-center" id="successModalContent">
        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-500/30">
            <span class="material-symbols-outlined text-4xl text-green-400">task_alt</span>
        </div>
        <h3 class="text-2xl font-headline text-[#F4F3EF] mb-2">Cadastro Realizado!</h3>
        <p class="text-[#d0c5af] text-sm leading-relaxed mb-6">{{ session('success') }}</p>

        @if(session('ticket_number') && session('raffle_title') && session('prize_name'))
        <div class="bg-black/20 rounded-xl p-5 mb-6 space-y-4 text-left">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#f2ca50]">confirmation_number</span>
                <div>
                    <p class="text-[10px] text-[#d0c5af]/50 font-mono tracking-widest uppercase">Seu Bilhete</p>
                    <p class="text-[#f2ca50] font-bold font-mono text-lg tracking-wider">{{ session('ticket_number') }}</p>
                </div>
            </div>
            <div class="border-t border-white/5 pt-4 flex items-center gap-3">
                <span class="material-symbols-outlined text-[#f2ca50]">redeem</span>
                <div>
                    <p class="text-[10px] text-[#d0c5af]/50 font-mono tracking-widest uppercase">Sorteio</p>
                    <p class="text-[#F4F3EF] font-bold text-sm">{{ session('raffle_title') }}</p>
                    <p class="text-[#d0c5af] text-xs">Prêmio: <span class="text-[#f2ca50] font-bold">{{ session('prize_name') }}</span></p>
                </div>
            </div>
        </div>
        @endif

        <button onclick="closeSuccessModal()" class="w-full px-6 py-3 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-xl btn-press">
            CONTINUAR
        </button>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById('successModal');
        const modalContent = document.getElementById('successModalContent');
        if (modal) {
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        }
    });

    function closeSuccessModal() {
        const modal = document.getElementById('successModal');
        const modalContent = document.getElementById('successModalContent');
        if (modal) {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    }
</script>
@endpush
@endif

<style>
    .tab-active-vault, .tab-active-modal { background: #f2ca50; color: #6b5500; }
    .tab-inactive-vault, .tab-inactive-modal { background: transparent; color: #d0c5af; }
    .tab-inactive-vault:hover, .tab-inactive-modal:hover { background: rgba(255,255,255,0.05); color: #F4F3EF; }
</style>
<script>
    var currentModeVault = 'phone';
    var currentModeModal = 'phone';

    function switchTabVault(mode) {
        currentModeVault = mode;
        var input = document.getElementById('ticket-search-vault');
        var label = document.getElementById('search-label-vault');
        var hint = document.getElementById('search-hint-vault');
        var tabPhone = document.getElementById('tab-phone-vault');
        var tabCpf = document.getElementById('tab-cpf-vault');

        input.value = '';
        input.focus();

        if (mode === 'phone') {
            input.name = 'phone';
            input.placeholder = '(XX) XXXXX-XXXX';
            label.textContent = 'Número de Celular';
            hint.textContent = 'INFORME O CELULAR COM DDD PARA CONSULTAR';
            tabPhone.className = tabPhone.className.replace('tab-inactive-vault', 'tab-active-vault');
            tabCpf.className = tabCpf.className.replace('tab-active-vault', 'tab-inactive-vault');
        } else {
            input.name = 'cpf';
            input.placeholder = '000.000.000-00';
            label.textContent = 'Número do CPF';
            hint.textContent = 'INFORME O CPF CADASTRADO PARA CONSULTAR';
            tabCpf.className = tabCpf.className.replace('tab-inactive-vault', 'tab-active-vault');
            tabPhone.className = tabPhone.className.replace('tab-active-vault', 'tab-inactive-vault');
        }
    }

    function switchTabModal(mode) {
        currentModeModal = mode;
        var input = document.getElementById('ticket-search-modal');
        var label = document.getElementById('search-label-modal');
        var hint = document.getElementById('search-hint-modal');
        var tabPhone = document.getElementById('tab-phone-modal');
        var tabCpf = document.getElementById('tab-cpf-modal');

        input.value = '';
        input.focus();

        if (mode === 'phone') {
            input.name = 'phone';
            input.placeholder = '(XX) XXXXX-XXXX';
            label.textContent = 'Número de Celular';
            hint.textContent = 'INFORME O CELULAR COM DDD PARA CONSULTAR';
            tabPhone.className = tabPhone.className.replace('tab-inactive-modal', 'tab-active-modal');
            tabCpf.className = tabCpf.className.replace('tab-active-modal', 'tab-inactive-modal');
        } else {
            input.name = 'cpf';
            input.placeholder = '000.000.000-00';
            label.textContent = 'Número do CPF';
            hint.textContent = 'INFORME O CPF CADASTRADO PARA CONSULTAR';
            tabCpf.className = tabCpf.className.replace('tab-inactive-modal', 'tab-active-modal');
            tabPhone.className = tabPhone.className.replace('tab-active-modal', 'tab-inactive-modal');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var vaultInput = document.getElementById('ticket-search-vault');
        var modalInput = document.getElementById('ticket-search-modal');

        function maskHandler(e, mode) {
            var v = e.target.value.replace(/\D/g, '');
            if (mode === 'phone') {
                var m = v.match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
                e.target.value = !m[2] ? m[1] : '(' + m[1] + ') ' + m[2] + (m[3] ? '-' + m[3] : '');
            } else {
                v = v.substring(0, 11);
                if (v.length > 9) e.target.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
                else if (v.length > 6) e.target.value = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
                else if (v.length > 3) e.target.value = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
                else e.target.value = v;
            }
        }

        if (vaultInput) {
            vaultInput.addEventListener('input', function(e) {
                maskHandler(e, currentModeVault);
            });
        }
        if (modalInput) {
            modalInput.addEventListener('input', function(e) {
                maskHandler(e, currentModeModal);
            });
        }
    });
</script>
@endsection
