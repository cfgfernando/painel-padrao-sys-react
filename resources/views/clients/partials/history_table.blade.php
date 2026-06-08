<div id="history-container" class="bg-white border border-slate-200 rounded-xl shadow-xs p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4 mb-4">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-500">stars</span> Histórico de Sorteios Avançado
        </h3>
        
        <form id="history-filter-form" action="{{ route('clients.history', $client, false) }}" method="GET" class="flex flex-wrap items-center gap-3">
            
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar sorteio..." class="pl-9 pr-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 w-48">
            </div>

            <select name="win_status" class="py-1.5 pl-3 pr-8 text-xs border border-slate-200 rounded-lg focus:ring-2 focus:ring-amber-500">
                <option value="all" {{ request('win_status') === 'all' ? 'selected' : '' }}>Todos os Bilhetes</option>
                <option value="winner" {{ request('win_status') === 'winner' ? 'selected' : '' }}>Apenas Vencedores</option>
            </select>

            <select name="claim_status" class="py-1.5 pl-3 pr-8 text-xs border border-slate-200 rounded-lg focus:ring-2 focus:ring-amber-500">
                <option value="all" {{ request('claim_status') === 'all' ? 'selected' : '' }}>Qualquer Status de Brinde</option>
                <option value="claimed" {{ request('claim_status') === 'claimed' ? 'selected' : '' }}>Brinde Retirado</option>
                <option value="pending" {{ request('claim_status') === 'pending' ? 'selected' : '' }}>Brinde Pendente</option>
            </select>
        </form>
    </div>

    @if($history->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider font-bold text-slate-500">
                        <th class="p-3 rounded-tl-lg">Sorteio</th>
                        <th class="p-3">Bilhete</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center rounded-tr-lg">Ação / Brinde</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @foreach($history as $ticket)
                        <tr class="hover:bg-slate-50/50 transition-colors {{ $ticket->is_winner ? 'bg-emerald-50/30' : '' }}">
                            <td class="p-3 font-medium text-slate-800">
                                {{ $ticket->raffle->title ?? 'Sorteio Atual' }}
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    @if($ticket->raffle && $ticket->raffle->drawn_at)
                                        Sorteado: {{ $ticket->raffle->drawn_at->format('d/m/Y') }}
                                    @elseif($ticket->raffle && $ticket->raffle->draw_scheduled_at)
                                        Agendado: {{ $ticket->raffle->draw_scheduled_at->format('d/m/Y') }}
                                    @else
                                        Em Andamento
                                    @endif
                                </div>
                            </td>
                            <td class="p-3 font-mono text-slate-600">
                                {{ $ticket->ticket_number }}
                            </td>
                            <td class="p-3 text-center">
                                @if($ticket->is_winner)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200 shadow-xs">
                                        <span class="material-symbols-outlined text-[12px]">emoji_events</span> Vencedor
                                    </span>
                                @elseif($ticket->raffle && $ticket->raffle->status === 'finished')
                                    <span class="inline-flex px-2 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-full">Finalizado</span>
                                @else
                                    <span class="inline-flex px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-full border border-blue-100">Ativo</span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if($ticket->is_winner)
                                    @php
                                        $ticketComms = $communications->where('raffle_id', $ticket->raffle_id);
                                        $commCount = $ticketComms->count();
                                        $lastComm = $ticketComms->first();
                                    @endphp
                                    <div class="flex flex-col items-center gap-1.5">
                                        @if($commCount > 0)
                                            <span class="text-[10px] text-slate-500 font-mono flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[12px] text-emerald-500">whatsapp</span>
                                                {{ $commCount }}x comunicado
                                                @if($lastComm)
                                                    <span class="text-slate-400">({{ $lastComm->sent_at->format('d/m H:i') }})</span>
                                                @endif
                                            </span>
                                        @endif
                                        @if($ticket->prize_claimed_at)
                                            <span class="text-[10px] font-bold text-emerald-600 flex items-center justify-center gap-1">
                                                <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                                Retirado ({{ $ticket->prize_claimed_at->format('d/m/y') }})
                                            </span>
                                        @else
                                            <form action="{{ route('clients.claim_prize', $ticket->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-lg transition-colors shadow-xs">
                                                    Registrar Retirada
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-center history-pagination-links">
            {{ $history->appends(request()->except('page'))->links() }}
        </div>
    @else
        <div class="text-center py-10 bg-slate-50 rounded-lg border border-dashed border-slate-200">
            <span class="material-symbols-outlined text-slate-300 text-4xl mb-2">inbox</span>
            <p class="text-slate-500 text-sm font-medium">Nenhum bilhete encontrado com os filtros atuais.</p>
            <button type="button" onclick="document.querySelector('#history-filter-form').reset(); document.querySelector('#history-filter-form').dispatchEvent(new Event('change'));" class="text-amber-600 text-xs font-bold hover:underline mt-2">Limpar Filtros</button>
        </div>
    @endif
</div>

<script>
    if (typeof window.setupHistoryTable === 'undefined') {
        window.setupHistoryTable = function() {
            const form = document.getElementById('history-filter-form');
            if (!form) return;

            let timeout = null;
            
            function fetchHistory(url) {
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('history-wrapper').innerHTML = html;
                        window.setupHistoryTable(); // Re-bind events for the new HTML
                    })
                    .catch(err => {
                        console.error("Erro ao buscar histórico:", err);
                        alert("Erro de conexão ao atualizar a tabela.");
                    });
            }

            // Handle Form Inputs (Filters)
            form.querySelectorAll('input, select').forEach(input => {
                input.addEventListener('input', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        const url = new URL(form.action, window.location.origin);
                        const formData = new FormData(form);
                        formData.forEach((value, key) => url.searchParams.append(key, value));
                        fetchHistory(url);
                    }, 500);
                });
                
                if (input.tagName === 'SELECT') {
                    input.addEventListener('change', function() {
                        const url = new URL(form.action, window.location.origin);
                        const formData = new FormData(form);
                        formData.forEach((value, key) => url.searchParams.append(key, value));
                        fetchHistory(url);
                    });
                }
            });

            // Handle Pagination Links
            document.querySelectorAll('.history-pagination-links a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    fetchHistory(this.href);
                });
            });
        };
        
        // Initial setup
        setTimeout(window.setupHistoryTable, 100);
    }
</script>
