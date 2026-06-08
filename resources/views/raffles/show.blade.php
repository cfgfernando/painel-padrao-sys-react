<x-app-layout>
    @section('title', $raffle->title)

    <div class="space-y-6 animate-reveal-up max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <a href="{{ route('raffles.index') }}" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-widest font-mono flex items-center gap-1 mb-2">
                    <span class="material-symbols-outlined text-[14px]">arrow_back</span> Voltar
                </a>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $raffle->title }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-[9px] bg-{{ $raffle->status_color }}-50 text-{{ $raffle->status_color }}-700 font-bold px-2.5 py-0.5 rounded-full border border-{{ $raffle->status_color }}-200 font-mono uppercase">{{ $raffle->status_label }}</span>
                    @if($raffle->is_auto_draw && $raffle->draw_scheduled_at && in_array($raffle->status, ['draft', 'active']))
                        <span class="text-[9px] bg-blue-50 text-blue-600 font-bold px-2.5 py-0.5 rounded-full border border-blue-200 font-mono flex items-center gap-1">
                            <span class="material-symbols-outlined text-[12px]">schedule</span> {{ $raffle->draw_scheduled_at->format('d/m/Y H:i') }}
                        </span>
                    @endif
                    @if($raffle->drawn_at)
                        <span class="text-[10px] font-mono text-slate-400">Sorteado em {{ $raffle->drawn_at->format('d/m/Y H:i') }}</span>
                    @endif
                </div>
            </div>
            <div class="flex gap-2 flex-wrap">
                @if($raffle->status === 'draft')
                    <button type="button" onclick="document.getElementById('modal-activate-raffle').classList.remove('hidden'); document.body.style.overflow = 'hidden';" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">play_arrow</span> Ativar Lote
                    </button>
                @elseif($raffle->status === 'active')
                    <button type="button" onclick="document.getElementById('modal-lock-raffle').classList.remove('hidden'); document.body.style.overflow = 'hidden';" class="px-4 py-2.5 bg-amber-500 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-amber-600 active:scale-95 transition-all flex items-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">lock</span> Assinar Sorteio
                    </button>
                @elseif($raffle->status === 'closed')
                    <button onclick="startLiveDraw()" class="px-6 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-emerald-700 active:scale-95 transition-all flex items-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">casino</span> Iniciar Sorteio Oficial
                    </button>
                @endif
            </div>
        </div>

        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Formulário de Configuração (Esquerda) -->
            <div class="lg:col-span-1 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs h-fit">
                <div class="mb-5 border-b border-slate-100 pb-4">
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600 text-[20px]">tune</span>
                        Regras do Motor
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Configure os pesos e filtros antes de ativar.</p>
                </div>

                <form action="{{ route('raffles.update', $raffle) }}" method="POST" enctype="multipart/form-data" hx-boost="false" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Título da Campanha</label>
                        <input type="text" name="title" value="{{ $raffle->title }}" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                    </div>
                    
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" rows="2" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>{{ $raffle->description }}</textarea>
                    </div>
                    
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Prêmio Físico/Serviço</label>
                        <input type="text" name="prize_name" value="{{ $raffle->prize_name }}" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição do Prêmio</label>
                        <textarea name="prize_description" rows="2" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>{{ $raffle->prize_description }}</textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Imagem do Sorteio</label>
                        @if($raffle->image_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $raffle->image_path) }}" alt="Imagem do Sorteio" class="w-32 h-24 object-cover rounded-lg border border-slate-200">
                            </div>
                        @endif
                        <input type="file" name="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer border border-slate-200 rounded-lg" {{ in_array($raffle->status, ['closed', 'finished']) ? 'disabled' : '' }}>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Bilhetes (VIP)</label>
                            <input type="number" name="tickets_vip" value="{{ $raffle->tickets_vip }}" class="w-full text-sm font-mono font-bold text-blue-600 border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-center {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Bilhetes (REG)</label>
                            <input type="number" name="tickets_regular" value="{{ $raffle->tickets_regular }}" class="w-full text-sm font-mono font-bold text-slate-700 border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-center {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Qualificação (Dias)</label>
                        <select name="qualification_days_limit" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'disabled' : '' }}>
                            <option value="">Todos os clientes (Sem filtro)</option>
                            <option value="30" {{ $raffle->qualification_days_limit == 30 ? 'selected' : '' }}>Últimos 30 dias</option>
                            <option value="45" {{ $raffle->qualification_days_limit == 45 ? 'selected' : '' }}>Últimos 45 dias</option>
                            <option value="90" {{ $raffle->qualification_days_limit == 90 ? 'selected' : '' }}>Últimos 90 dias</option>
                        </select>
                        @if(in_array($raffle->status, ['closed', 'finished']))
                            <input type="hidden" name="qualification_days_limit" value="{{ $raffle->qualification_days_limit }}">
                        @endif
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Cooldown Ganhador</label>
                        <select name="winner_cooldown_months" class="w-full text-sm border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-slate-50 text-slate-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'disabled' : '' }}>
                            <option value="">Sem bloqueio</option>
                            <option value="1" {{ $raffle->winner_cooldown_months == 1 ? 'selected' : '' }}>Bloquear ganhadores de 1 mês atrás</option>
                            <option value="3" {{ $raffle->winner_cooldown_months == 3 ? 'selected' : '' }}>Bloquear ganhadores de 3 meses atrás</option>
                        </select>
                        @if(in_array($raffle->status, ['closed', 'finished']))
                            <input type="hidden" name="winner_cooldown_months" value="{{ $raffle->winner_cooldown_months }}">
                        @endif
                    </div>

                    <div class="bg-blue-50/50 p-3 rounded-lg border border-blue-100 mt-4">
                        <label class="text-[10px] font-bold text-blue-800 uppercase tracking-widest font-mono block mb-1">Data de Encerramento (Opcional)</label>
                        <input type="datetime-local" name="ends_at" value="{{ $raffle->ends_at ? $raffle->ends_at->format('Y-m-d\TH:i') : '' }}" class="w-full text-sm border-blue-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-blue-50/50 text-blue-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                        @if(in_array($raffle->status, ['closed', 'finished']))
                            <input type="hidden" name="ends_at" value="{{ $raffle->ends_at ? $raffle->ends_at->format('Y-m-d\TH:i') : '' }}">
                        @endif
                    </div>

                    <div class="bg-blue-50/50 p-3 rounded-lg border border-blue-100 mt-4">
                        <label class="flex items-center gap-2 cursor-pointer mb-2">
                            <input type="checkbox" name="is_auto_draw" class="rounded border-blue-300 text-blue-600 shadow-xs focus:ring-blue-500" onchange="document.getElementById('edit-auto-draw-date').style.display = this.checked ? 'block' : 'none'" {{ $raffle->is_auto_draw ? 'checked' : '' }} {{ in_array($raffle->status, ['closed', 'finished']) ? 'disabled' : '' }}>
                            <span class="text-[10px] font-bold text-blue-800 uppercase tracking-widest font-mono">Agendamento Automático</span>
                        </label>
                        <div id="edit-auto-draw-date" style="display: {{ $raffle->is_auto_draw ? 'block' : 'none' }};">
                            <input type="datetime-local" name="draw_scheduled_at" value="{{ $raffle->draw_scheduled_at ? $raffle->draw_scheduled_at->format('Y-m-d\TH:i') : '' }}" class="w-full text-sm border-blue-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ in_array($raffle->status, ['closed', 'finished']) ? 'bg-blue-50/50 text-blue-500' : '' }}" {{ in_array($raffle->status, ['closed', 'finished']) ? 'readonly' : '' }}>
                        </div>
                        @if(in_array($raffle->status, ['closed', 'finished']))
                            <input type="hidden" name="is_auto_draw" value="{{ $raffle->is_auto_draw ? '1' : '' }}">
                            <input type="hidden" name="draw_scheduled_at" value="{{ $raffle->draw_scheduled_at ? $raffle->draw_scheduled_at->format('Y-m-d\TH:i') : '' }}">
                        @endif
                    </div>

                    @if(!in_array($raffle->status, ['closed', 'finished']))
                        <div class="pt-4 flex flex-col gap-2">
                            <button type="submit" class="w-full px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-slate-800 transition-all text-center">
                                Salvar Regras
                            </button>
                            @if($raffle->status === 'draft')
                                <button type="button" onclick="if(confirm('Tem certeza que deseja excluir esta campanha?')) { document.getElementById('delete-form').submit(); }" class="w-full px-4 py-2 bg-rose-50 text-rose-600 rounded-lg text-sm font-bold hover:bg-rose-100 transition-all text-center border border-rose-200">
                                    Excluir Rascunho
                                </button>
                            @endif
                        </div>
                    @endif
                </form>
                @if($raffle->status === 'draft')
                <form id="delete-form" action="{{ route('raffles.destroy', $raffle) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endif

                @if($raffle->status === 'active')
                    <form action="{{ route('raffles.regenerate', $raffle) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold shadow-xs hover:bg-slate-200 transition-all text-center border border-slate-200">
                            Regerar Lote
                        </button>
                    </form>
                @endif
            </div>

            <!-- Coluna da Direita -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                
                <!-- Painel Criptográfico (Direita - Topo) -->
                <div class="bg-slate-900 p-6 rounded-2xl shadow-lg border border-slate-800 text-white relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 opacity-10">
                        <span class="material-symbols-outlined text-[150px]">fingerprint</span>
                    </div>
                    
                    <h3 class="text-base font-extrabold tracking-tight flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-emerald-400 text-[20px]">verified_user</span>
                        Auditoria Provably Fair
                    </h3>

                    <div class="space-y-4">
                        <!-- Server Seed -->
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Server Seed (Gerado no início)</label>
                                <span class="text-[9px] bg-emerald-900/50 text-emerald-400 font-bold px-2 py-0.5 rounded border border-emerald-800 font-mono">GERADO</span>
                            </div>
                            <div class="bg-slate-950 p-3 rounded-lg border border-slate-800 font-mono text-xs text-slate-300 break-all">
                                {{ $raffle->server_seed }}
                            </div>
                        </div>

                        <!-- Client Seed Hash -->
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Client Seed Hash (Assinatura do Lote)</label>
                                @if($raffle->client_seed_hash)
                                    <span class="text-[9px] bg-emerald-900/50 text-emerald-400 font-bold px-2 py-0.5 rounded border border-emerald-800 font-mono">ASSINADO</span>
                                @else
                                    <span class="text-[9px] bg-amber-900/50 text-amber-400 font-bold px-2 py-0.5 rounded border border-amber-800 font-mono">AGUARDANDO FECHAMENTO</span>
                                @endif
                            </div>
                            <div class="bg-slate-950 p-3 rounded-lg border border-slate-800 font-mono text-xs {{ $raffle->client_seed_hash ? 'text-slate-300' : 'text-slate-600' }} break-all">
                                {{ $raffle->client_seed_hash ?? 'Trave o sorteio para gerar o Client Hash' }}
                            </div>
                        </div>

                        <!-- Final Audit Hash -->
                        @if($raffle->final_audit_hash)
                            <div class="pt-2 border-t border-slate-800">
                                <div class="flex justify-between items-center mb-1">
                                    <label class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest font-mono">Final Audit Hash (sha256)</label>
                                </div>
                                <div class="bg-emerald-950/30 p-3 rounded-lg border border-emerald-900 font-mono text-xs text-emerald-400 break-all">
                                    {{ $raffle->final_audit_hash }}
                                </div>
                                @if($raffle->winnerTicket)
                                    <p class="text-[10px] font-mono text-slate-400 mt-2">
                                        Cálculo: hexdec(substr(hash, 0, 8)) % {{ $ticketCount }} = <span class="text-white font-bold">{{ $raffle->winnerTicket->index_position }}</span>
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Tabela de Auditoria (Direita - Fundo) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs flex-1 flex flex-col overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Ledger de Bilhetes</h3>
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mt-0.5">{{ number_format($ticketCount) }} bilhetes matematicamente ordenados</p>
                        </div>
                    </div>
                    <div class="overflow-y-auto max-h-[400px]">
                        <table class="w-full text-left border-collapse relative">
                            <thead class="bg-slate-50 sticky top-0 z-10 border-b border-slate-200 shadow-sm">
                                <tr>
                                    <th class="px-6 py-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono w-16">Índice</th>
                                    <th class="px-6 py-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Bilhete</th>
                                    <th class="px-6 py-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cliente</th>
                                    <th class="px-6 py-2.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($raffle->tickets()->orderBy('index_position')->get() as $ticket)
                                    <tr class="hover:bg-slate-50/50 transition-colors {{ $ticket->is_winner ? 'bg-emerald-50/50 ring-1 ring-inset ring-emerald-200' : '' }}">
                                        <td class="px-6 py-2.5 text-[11px] font-mono font-bold text-slate-400">
                                            [{{ str_pad($ticket->index_position, 4, '0', STR_PAD_LEFT) }}]
                                        </td>
                                        <td class="px-6 py-2.5 text-[11px] font-mono font-extrabold {{ $ticket->is_winner ? 'text-emerald-700' : 'text-slate-800' }}">
                                            #{{ $ticket->ticket_number }}
                                            @if($ticket->is_winner)
                                                <span class="material-symbols-outlined text-[12px] text-emerald-500 inline-block align-middle ml-1">stars</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-2.5 text-[12px] font-bold text-slate-700 truncate max-w-[150px]">
                                            {{ $ticket->client->name }}
                                        </td>
                                        <td class="px-6 py-2.5">
                                            <div class="w-5 h-5 rounded {{ $ticket->client->category === 'vip_monthly' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center font-bold text-[8px] font-mono" title="{{ $ticket->client->category_label }}">
                                                {{ $ticket->client->category === 'vip_monthly' ? 'VIP' : 'REG' }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-[10px] text-slate-400 font-mono uppercase tracking-widest">
                                            Nenhum bilhete gerado ainda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Live Draw Overlay (Provably Fair) -->
    <div id="live-draw-overlay" class="fixed inset-0 z-[200] hidden">
        <div class="fixed inset-0 bg-slate-900/95 backdrop-blur-lg"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="text-center relative z-10 w-full max-w-2xl">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-900/50 border border-emerald-500/30 rounded-full mb-8">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></div>
                    <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest font-mono">Provably Fair Engine Ativo</span>
                </div>

                <!-- Suspense Carousel -->
                <div id="draw-carousel" class="text-4xl md:text-6xl font-extrabold text-white tracking-tight py-6 overflow-hidden flex items-center justify-center h-32 transition-transform">
                    Preparando criptografia...
                </div>
                
                <!-- Hash Scanner Visualization -->
                <div class="mt-8">
                    <p class="text-[9px] font-mono text-slate-500 mb-2 uppercase tracking-widest">Hash Calculation Trace</p>
                    <div class="w-full bg-slate-800 rounded-md h-8 relative overflow-hidden flex items-center px-2 font-mono text-[10px] text-slate-600">
                        <span id="hash-trace">a8f5f167f44f4964e6c998dee827110c...</span>
                        <div id="draw-progress" class="absolute top-0 left-0 bottom-0 bg-blue-500/20 border-r border-blue-400 transition-all duration-100" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Winner Modal -->
    <div id="winner-modal" class="fixed inset-0 z-[210] hidden">
        <div class="fixed inset-0 bg-slate-900/90 backdrop-blur-md"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative animate-reveal-up text-center p-8 border border-slate-100">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 text-white shadow-lg border-4 border-white flex items-center justify-center mx-auto -mt-16 mb-4">
                    <span class="material-symbols-outlined text-[48px]">emoji_events</span>
                </div>
                
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest font-mono mb-1">Sorteio Validado (Provably Fair)</p>
                <p id="winner-name" class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2"></p>
                
                <div class="bg-slate-50 p-4 rounded-xl mt-6 border border-slate-200">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">Bilhete Campeão</p>
                    <p id="winner-ticket" class="text-2xl font-mono text-blue-600 font-extrabold tracking-widest"></p>
                </div>
                
                <div class="mt-4 text-left bg-slate-900 p-3 rounded-lg border border-slate-800">
                    <p class="text-[9px] font-bold text-emerald-400 uppercase tracking-widest font-mono mb-1">Final Audit Hash</p>
                    <p id="winner-hash" class="text-[9px] font-mono text-slate-400 break-all"></p>
                </div>

                <div class="mt-6">
                    <button onclick="window.location.reload()" class="px-6 py-3 bg-slate-900 text-white rounded-xl text-sm font-bold shadow-lg hover:bg-slate-800 active:scale-95 transition-all w-full">
                        Retornar ao Painel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Assinar Sorteio -->
    <div id="modal-lock-raffle" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="document.getElementById('modal-lock-raffle').classList.add('hidden'); document.body.style.overflow = '';"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 border border-slate-100 animate-reveal-up">
            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-amber-100 text-amber-500 rounded-full mb-4">
                <span class="material-symbols-outlined text-[32px]">warning</span>
            </div>
            <h3 class="text-xl font-extrabold text-slate-800 text-center mb-2">Atenção: Assinar Sorteio</h3>
            <p class="text-sm text-slate-500 text-center mb-6">
                Isso irá <b>travar o lote</b> e assinar o sorteio. Nenhuma modificação nos bilhetes poderá ser feita e o Hash Criptográfico será fechado para auditoria. Deseja prosseguir?
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="document.getElementById('modal-lock-raffle').classList.add('hidden'); document.body.style.overflow = '';" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                <form action="{{ route('raffles.lock', $raffle) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-amber-500 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-amber-600 active:scale-95 transition-all">Sim, Travar para Sorteio</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Ativar Campanha -->
    <div id="modal-activate-raffle" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="document.getElementById('modal-activate-raffle').classList.add('hidden'); document.body.style.overflow = '';"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 border border-slate-100 animate-reveal-up">
            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-blue-100 text-blue-600 rounded-full mb-4">
                <span class="material-symbols-outlined text-[32px]">play_circle</span>
            </div>
            <h3 class="text-xl font-extrabold text-slate-800 text-center mb-2">Atenção: Ativar Campanha</h3>
            <p class="text-sm text-slate-500 text-center mb-6">
                Deseja realmente ativar esta campanha? Os bilhetes serão distribuídos e calculados imediatamente com base nas regras atuais que você salvou.
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="document.getElementById('modal-activate-raffle').classList.add('hidden'); document.body.style.overflow = '';" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                <form action="{{ route('raffles.activate', $raffle) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">Sim, Ativar Campanha</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function startLiveDraw() {
        var overlay = document.getElementById('live-draw-overlay');
        var carousel = document.getElementById('draw-carousel');
        var progress = document.getElementById('draw-progress');
        var hashTrace = document.getElementById('hash-trace');

        // Impede duplo clique e rolagens
        if (!overlay.classList.contains('hidden')) return;
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // 1. Array de suspense via Endpoint secundário
        fetch('{{ route("raffles.draw-animation", $raffle) }}')
            .then(r => r.json())
            .then(animationData => {
                var names = animationData.names || ['Validando bilhetes...', 'Gerando Hash...'];
                
                // 2. Realiza o Sorteio de Fato silenciosamente no backend via POST AJAX
                fetch('{{ route("raffles.draw", $raffle) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(drawResult => {
                    if (drawResult.error) {
                        alert("Erro do Servidor: " + drawResult.error);
                        window.location.reload();
                        return;
                    }

                    // 3. Sorteio concluído no backend, iniciar animação visual suspense de 5s
                    var duration = 5000;
                    var startTime = performance.now();
                    var currentIndex = 0;
                    var lastSwitch = 0;
                    var switchInterval = 50; // Bem rápido no início (60fps feel)

                    function animate(now) {
                        var elapsed = now - startTime;
                        var pct = Math.min((elapsed / duration) * 100, 100);
                        progress.style.width = pct + '%';

                        // Gera hashes aleatórios na trace
                        if (Math.random() > 0.5) {
                            hashTrace.textContent = Array.from({length: 64}, () => Math.floor(Math.random()*16).toString(16)).join('');
                        }

                        // Curva de lentidão (Suspense)
                        var dynamicInterval = switchInterval + Math.pow(elapsed / duration, 3) * 600;

                        if (now - lastSwitch > dynamicInterval) {
                            currentIndex = (currentIndex + 1) % names.length;
                            carousel.textContent = names[currentIndex];
                            carousel.style.transform = 'scale(1.02)';
                            setTimeout(() => { carousel.style.transform = 'scale(1)'; }, 50);
                            lastSwitch = now;
                        }

                        if (elapsed < duration) {
                            requestAnimationFrame(animate);
                        } else {
                            // 4. Concluiu animação -> Exibe o VENCEDOR REAL do drawResult
                            carousel.textContent = drawResult.winner_name;
                            carousel.style.transform = 'scale(1.2)';
                            carousel.style.transition = 'transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                            carousel.classList.add('text-emerald-400');
                            
                            hashTrace.textContent = drawResult.final_audit_hash;
                            hashTrace.classList.add('text-emerald-400', 'font-bold');

                            // Exibe Modal de Vitória após 1.5s
                            setTimeout(function() {
                                overlay.classList.add('hidden');
                                document.getElementById('winner-name').textContent = drawResult.winner_name;
                                document.getElementById('winner-ticket').textContent = '#' + drawResult.ticket_number;
                                document.getElementById('winner-hash').textContent = drawResult.final_audit_hash;
                                document.getElementById('winner-modal').classList.remove('hidden');
                            }, 1500);
                        }
                    }

                    requestAnimationFrame(animate);

                })
                .catch(err => {
                    alert('Erro de comunicação com o servidor criptográfico.');
                    window.location.reload();
                });
            });
    }
    </script>
</x-app-layout>
