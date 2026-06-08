@if($client)
    <div class="mb-6 text-center">
        <h4 class="text-[#F4F3EF] text-lg font-headline">Olá, {{ explode(' ', $client->name)[0] }}!</h4>
        <p class="text-[#d0c5af] text-sm">Estes são seus registros validados via SHA256.</p>
        <div class="flex items-center justify-center gap-4 mt-3">
            <span class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest">📱 {{ $client->formatted_phone }}</span>
            @if($client->cpf)
            <span class="font-mono text-[10px] text-[#d0c5af]/50 tracking-widest">🗒️ CPF: {{ $client->privacy_cpf }}</span>
            @endif
        </div>
    </div>

    @if($tickets->count() > 0)
        @if(isset($activeRaffle))
            <div class="mb-8 p-6 bg-gradient-to-r from-[#f2ca50]/20 to-transparent border border-[#f2ca50]/30 rounded-xl">
                <h5 class="text-[#f2ca50] font-headline text-xl mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined">redeem</span> Prêmio em Jogo: {{ $activeRaffle->prize_name }}
                </h5>
                <p class="text-[#d0c5af] text-sm mb-1">{{ $activeRaffle->prize_description }}</p>
                <p class="text-[#f2ca50]/80 text-xs font-mono mt-3">
                    Próximo Sorteio: {{ $activeRaffle->draw_scheduled_at ? $activeRaffle->draw_scheduled_at->format('d/m/Y') : 'Em Andamento' }}
                </p>
            </div>
        @endif

        <div class="space-y-4">
            @foreach($tickets as $ticket)
            <div class="glass-panel rounded-xl p-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-white/5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#f2ca50]/10 flex items-center justify-center text-[#f2ca50] shadow-[0_0_15px_rgba(242,202,80,0.2)]">
                        <span class="material-symbols-outlined">confirmation_number</span>
                    </div>
                    <div>
                        <p class="font-mono text-[#F4F3EF] font-bold text-xl tracking-widest">{{ $ticket->ticket_number }}</p>
                        <p class="text-[#d0c5af] text-xs mt-1">Sorteio: {{ $ticket->raffle->title ?? 'Sorteio Atual' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="font-mono text-[10px] px-3 py-1 bg-green-500/10 text-green-400 border border-green-500/20 rounded-full uppercase tracking-widest">
                        ATIVO PARA SORTEIO
                    </span>
                    <p class="text-[#d0c5af]/50 text-[10px] mt-2">Gerado em: {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 bg-white/5 rounded-xl border border-white/10">
            <span class="material-symbols-outlined text-[#f2ca50] text-4xl mb-4">search_off</span>
            <p class="text-[#d0c5af] text-sm">Você ainda não possui bilhetes para o sorteio ativo.</p>
            <p class="text-[#d0c5af]/50 text-xs mt-2">Agende um serviço para garantir sua participação.</p>
        </div>
    @endif
@else
    <div class="text-center py-10">
        <span class="material-symbols-outlined text-[#f2ca50] text-4xl mb-4">error</span>
        <h4 class="text-[#F4F3EF] text-lg font-headline mb-2">Registro Não Encontrado</h4>
        <p class="text-[#d0c5af] text-sm">Não localizamos nenhum cliente com o dado informado.</p>
        <p class="text-[#d0c5af]/40 text-xs mt-2">Verifique o número de celular ou CPF e tente novamente.</p>
    </div>
@endif
