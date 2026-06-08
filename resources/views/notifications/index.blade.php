<x-app-layout>
    @section('title', 'Fila de Notificações')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Notificações</h2>
                <p class="text-slate-500 mt-1 font-medium">Fila de notificações WhatsApp para clientes.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Total</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ number_format($stats['total']) }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest font-mono">Enfileirados</p>
                <p class="text-2xl font-extrabold text-amber-600 font-mono mt-1">{{ number_format($stats['queued']) }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest font-mono">Enviados</p>
                <p class="text-2xl font-extrabold text-emerald-600 font-mono mt-1">{{ number_format($stats['sent']) }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest font-mono">Falharam</p>
                <p class="text-2xl font-extrabold text-rose-600 font-mono mt-1">{{ number_format($stats['failed']) }}</p>
            </div>
        </div>

        <!-- Filtros -->
        <div class="flex gap-2 flex-wrap">
            @foreach(['all' => 'Todos', 'queued' => 'Enfileirados', 'sending' => 'Enviando', 'sent' => 'Enviados', 'failed' => 'Falharam'] as $key => $label)
                <a href="{{ route('notifications.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-widest font-mono transition-all {{ (request('status') ?? ($key === 'all' ? null : '')) === ($key === 'all' ? null : $key) ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Tabela -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cliente</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Tipo</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Mensagem</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Status</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($notifications as $n)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-[9px] font-mono shrink-0">
                                            {{ strtoupper(substr($n->client->name ?? '?', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-800 truncate">{{ $n->client->name ?? '—' }}</p>
                                            <p class="text-[10px] text-slate-400 font-mono">{{ $n->client->formatted_phone ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="text-[9px] bg-slate-100 text-slate-600 font-bold px-2 py-0.5 rounded-full border border-slate-200 font-mono uppercase">{{ $n->type_label }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 max-w-[250px] truncate">{{ $n->message }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="text-[9px] bg-{{ $n->status_color }}-50 text-{{ $n->status_color }}-700 font-bold px-2.5 py-0.5 rounded-full border border-{{ $n->status_color }}-200 font-mono uppercase">{{ $n->status_label }}</span>
                                    @if($n->error_message)
                                        <p class="text-[9px] text-rose-500 mt-0.5 truncate max-w-[150px]">{{ $n->error_message }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($n->client && $n->client->phone)
                                            <a href="{{ route('notifications.send-whatsapp', $n) }}" target="_blank"
                                               class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200/50 flex items-center justify-center hover:bg-emerald-100 transition-all" title="Enviar WhatsApp">
                                                <i class="fab fa-whatsapp text-[14px]"></i>
                                            </a>
                                        @endif
                                        @if($n->status === 'failed')
                                            <form action="{{ route('notifications.retry', $n) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 border border-amber-200/50 flex items-center justify-center hover:bg-amber-100 transition-all" title="Reenviar">
                                                    <span class="material-symbols-outlined text-[16px]">replay</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <span class="material-symbols-outlined text-[48px] text-slate-300">notifications_off</span>
                                    <p class="text-slate-500 font-medium mt-2">Nenhuma notificação na fila.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($notifications->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">{{ $notifications->appends(request()->query())->links() }}</div>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div id="flash-success" class="fixed bottom-6 right-6 z-[110] bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-bold flex items-center gap-2 animate-reveal-up">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            {{ session('success') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-success')?.remove(), 4000);</script>
    @endif
</x-app-layout>
