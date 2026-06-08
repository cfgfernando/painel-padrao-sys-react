@extends('layouts.portal')
@section('title', 'The Vault — Consulta de Bilhetes')
@section('description', 'Consulte seus bilhetes de sorteio com transparência total. Registros verificáveis e auditáveis.')

@section('content')
<section class="pt-32 md:pt-40 pb-24 md:pb-32 bg-[#121412] relative overflow-hidden">
    <div class="dust-container" id="vault-dust"></div>
    <div class="max-w-[1280px] mx-auto px-6 md:px-12 relative z-10">
        {{-- Section Header --}}
        <div class="max-w-2xl mb-20 fade-reveal">
            <span class="text-[#f2ca50] font-bold tracking-[0.4em] uppercase text-[12px] block mb-4">VIRTUE & VERITY</span>
            <h1 class="font-headline text-4xl md:text-6xl text-[#F4F3EF] mb-6">The Vault</h1>
            <p class="text-[#d0c5af] text-lg leading-relaxed">Seus registros, verificáveis e imutáveis. Consulte seus bilhetes e acompanhe sua jornada com transparência total.</p>
        </div>

        {{-- Vault Panel --}}
        <div class="max-w-2xl mx-auto">
            <div class="gold-border-gradient p-[1px] rounded-[24px] shadow-2xl relative overflow-hidden fade-reveal">
                <div class="bg-[#1f201e] p-10 md:p-14 rounded-[23px] relative {{ isset($tickets) ? 'vault-active' : '' }}">
                    <div class="scanning-line"></div>

                    <div class="flex items-center justify-between mb-10">
                        <h3 class="font-headline text-2xl md:text-3xl text-[#f2ca50] flex items-center gap-4">
                            Decifrar Registros
                            <svg class="w-6 h-6 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </h3>
                        <div class="flex gap-2">
                            <div class="w-2 h-2 rounded-full {{ isset($tickets) ? 'bg-green-400 shadow-[0_0_10px_#4ade80]' : 'bg-[#f2ca50] shadow-[0_0_10px_#f2ca50]' }}"></div>
                            <div class="w-2 h-2 rounded-full bg-[#f2ca50]/20"></div>
                            <div class="w-2 h-2 rounded-full bg-[#f2ca50]/20"></div>
                        </div>
                    </div>

                    {{-- Busca por Telefone ou CPF --}}
                    <form method="POST" action="{{ route('portal.tickets') }}" class="space-y-6" id="ticket-form">
                        @csrf

                        {{-- Seletor de modo --}}
                        <div class="flex gap-1 bg-black/20 p-1 rounded-xl">
                            <button type="button" id="tab-phone"
                                class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-active"
                                onclick="switchTab('phone')">
                                📱 Celular
                            </button>
                            <button type="button" id="tab-cpf"
                                class="flex-1 py-2.5 px-4 rounded-lg text-xs font-bold tracking-[0.2em] uppercase transition-all duration-200 tab-inactive"
                                onclick="switchTab('cpf')">
                                🗒️ CPF
                            </button>
                        </div>

                        {{-- Campo dinâmico --}}
                        <div class="relative">
                            <label id="search-label" class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Número de Celular</label>
                            <input id="ticket-search" type="text" name="phone" inputmode="numeric"
                                placeholder="(XX) XXXXX-XXXX"
                                value="{{ old('phone', $phone ?? '') }}"
                                class="w-full bg-transparent border border-[#d0c5af]/15 px-6 py-5 text-xl font-mono text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all tracking-wider rounded-xl placeholder:text-[#d0c5af]/20" required>
                            <p id="search-hint" class="mt-2 text-[10px] text-[#d0c5af]/40 font-mono tracking-widest">INFORME O CELULAR COM DDD PARA CONSULTAR</p>
                        </div>

                        <button type="submit" class="w-full px-8 py-5 bg-[#f2ca50] text-[#6b5500] font-bold tracking-[0.3em] uppercase text-sm hover:brightness-110 transition-all metallic-shimmer rounded-[16px] btn-press flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 21l-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/></svg>
                            INICIAR CONSULTA
                        </button>
                    </form>

                    @push('scripts')
                    <style>
                        .tab-active  { background: #f2ca50; color: #6b5500; }
                        .tab-inactive { background: transparent; color: #d0c5af; }
                        .tab-inactive:hover { background: rgba(255,255,255,0.05); color: #F4F3EF; }
                    </style>
                    <script>
                        var currentMode = 'phone';

                        function switchTab(mode) {
                            currentMode = mode;
                            var input  = document.getElementById('ticket-search');
                            var label  = document.getElementById('search-label');
                            var hint   = document.getElementById('search-hint');
                            var tabPhone = document.getElementById('tab-phone');
                            var tabCpf   = document.getElementById('tab-cpf');

                            input.value = '';
                            input.focus();

                            if (mode === 'phone') {
                                input.name        = 'phone';
                                input.placeholder = '(XX) XXXXX-XXXX';
                                label.textContent = 'Número de Celular';
                                hint.textContent  = 'INFORME O CELULAR COM DDD PARA CONSULTAR';
                                tabPhone.className = tabPhone.className.replace('tab-inactive','tab-active');
                                tabCpf.className   = tabCpf.className.replace('tab-active','tab-inactive');
                            } else {
                                input.name        = 'cpf';
                                input.placeholder = '000.000.000-00';
                                label.textContent = 'Número do CPF';
                                hint.textContent  = 'INFORME O CPF CADASTRADO PARA CONSULTAR';
                                tabCpf.className   = tabCpf.className.replace('tab-inactive','tab-active');
                                tabPhone.className  = tabPhone.className.replace('tab-active','tab-inactive');
                            }
                        }

                        // Máscara dinâmica
                        document.getElementById('ticket-search').addEventListener('input', function(e) {
                            var v = e.target.value.replace(/\D/g, '');
                            if (currentMode === 'phone') {
                                // Máscara telefone: (XX) XXXXX-XXXX
                                var m = v.match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
                                e.target.value = !m[2] ? m[1] : '(' + m[1] + ') ' + m[2] + (m[3] ? '-' + m[3] : '');
                            } else {
                                // Máscara CPF: 000.000.000-00
                                v = v.substring(0, 11);
                                if (v.length > 9)      e.target.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
                                else if (v.length > 6) e.target.value = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
                                else if (v.length > 3) e.target.value = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
                                else                   e.target.value = v;
                            }
                        });

                        // Se voltou com erro, detectar qual modo estava ativo
                        (function() {
                            var val = document.getElementById('ticket-search').value;
                            if (val && val.replace(/\D/g,'').length === 11 && !val.includes('(')) {
                                switchTab('cpf');
                            }
                        })();
                    <\/script>
                    @endpush

                    {{-- Status Bar --}}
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

            {{-- Results --}}
            @if(isset($tickets) && $tickets->count() > 0)
            <div class="mt-12 space-y-6 fade-reveal">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-3 h-3 rounded-full bg-green-400 shadow-[0_0_10px_#4ade80]"></div>
                    <span class="font-mono text-[11px] text-green-400 tracking-[0.2em] uppercase font-bold">REGISTROS ENCONTRADOS — {{ $tickets->count() }} BILHETE(S)</span>
                </div>

                @if(isset($client))
                <div class="glass-panel rounded-xl p-6 mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#f2ca50]/10 flex items-center justify-center text-[#f2ca50] font-headline font-bold text-lg">
                            {{ strtoupper(substr($client->name, 0, 2)) }}
                        </div>
                        <div>
                            <h4 class="text-[#F4F3EF] font-bold text-lg">{{ $client->name }}</h4>
                            <p class="text-[#d0c5af]/60 font-mono text-xs">{{ $client->formatted_phone }}</p>
                            @if($client->cpf)
                            <p class="text-[#d0c5af]/40 font-mono text-[10px] tracking-widest mt-0.5">CPF: {{ $client->privacy_cpf }}</p>
                            @endif
                        </div>
                        @if($client->category === 'vip_monthly')
                        <span class="ml-auto font-mono text-[9px] bg-[#f2ca50]/10 text-[#f2ca50] border border-[#f2ca50]/20 px-3 py-1 rounded-full font-bold tracking-widest uppercase">VIP</span>
                        @endif
                    </div>
                </div>
                @endif

                @foreach($tickets as $ticket)
                <div class="gold-border-gradient rounded-[16px] overflow-hidden">
                    <div class="bg-[#1f201e] p-6 md:p-8 rounded-[15px]">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <span class="font-mono text-[10px] text-[#f2ca50] font-bold tracking-widest uppercase">{{ $ticket->raffle->title ?? 'SORTEIO' }}</span>
                                <h4 class="text-[#F4F3EF] font-bold text-lg mt-1">Bilhete #{{ str_pad($ticket->ticket_number, 6, '0', STR_PAD_LEFT) }}</h4>
                            </div>
                            <span class="font-mono text-[9px] tracking-widest uppercase font-bold px-3 py-1 rounded-full border
                                {{ $ticket->is_winner ? 'bg-[#f2ca50]/10 text-[#f2ca50] border-[#f2ca50]/20' : 'bg-white/5 text-[#d0c5af]/60 border-white/10' }}">
                                {{ $ticket->is_winner ? 'GANHADOR' : 'ATIVO' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-[#d0c5af]/30">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span class="font-mono text-[10px] tracking-widest">Hash: {{ substr(md5($ticket->id . $ticket->ticket_number), 0, 8) }}...{{ substr(md5($ticket->id . $ticket->ticket_number), -4) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @elseif(isset($tickets) && $tickets->count() === 0)
            <div class="mt-12 glass-panel rounded-xl p-8 text-center fade-reveal">
                <svg class="w-12 h-12 text-[#d0c5af]/20 mx-auto mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8v8"/></svg>
                <p class="text-[#d0c5af]/50 font-mono text-sm uppercase tracking-widest">Nenhum bilhete encontrado</p>
                <p class="text-[#d0c5af]/30 text-sm mt-2">Verifique o número de telefone e tente novamente.</p>
            </div>
            @endif

            @if($errors->any())
            <div class="mt-8 glass-panel rounded-xl p-6 border-l-4 border-l-red-500 fade-reveal">
                <p class="text-red-400 font-mono text-sm">{{ $errors->first() }}</p>
            </div>
            @endif
        </div>
    </div>
</section>

@if (session('success'))
<div id="successModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#121412]/80 backdrop-blur-md transition-opacity duration-300">
    <div class="bg-[#1f201e] border border-[#f2ca50]/30 p-8 rounded-2xl shadow-2xl max-w-sm w-full mx-4 transform scale-95 opacity-0 transition-all duration-300 relative text-center" id="successModalContent">
        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-500/30">
            <span class="material-symbols-outlined text-4xl text-green-400">task_alt</span>
        </div>
        <h3 class="text-2xl font-headline text-[#F4F3EF] mb-2">Sucesso!</h3>
        <p class="text-[#d0c5af] text-sm leading-relaxed mb-8">{{ session('success') }}</p>
        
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

@endsection
