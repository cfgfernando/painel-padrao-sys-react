<x-app-layout>
    @section('title', 'Sorteios')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sorteios</h2>
                <p class="text-slate-500 mt-1 font-medium">Motor de campanhas e engajamento.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-raffle-create').classList.remove('hidden'); document.body.style.overflow = 'hidden';" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                Nova Campanha
            </button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
                <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest font-mono">Rascunho</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ $stats['draft'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest font-mono">Ativos</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ $stats['active'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest font-mono">Finalizados</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ $stats['finished'] }}</p>
            </div>
        </div>

        <!-- Listagem de Campanhas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($raffles as $raffle)
                @php
                    $color = $raffle->status_color;
                @endphp
                <a href="{{ route('raffles.show', $raffle) }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 block group">
                    <div class="flex justify-between items-start">
                        <span class="text-[9px] bg-{{ $color }}-50 text-{{ $color }}-700 font-bold px-2.5 py-0.5 rounded-full border border-{{ $color }}-200 font-mono uppercase">{{ $raffle->status_label }}</span>
                        <div class="w-9 h-9 rounded-xl bg-{{ $color }}-50 text-{{ $color }}-600 border border-{{ $color }}-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">{{ $raffle->status === 'finished' ? 'emoji_events' : ($raffle->status === 'active' ? 'casino' : 'edit_note') }}</span>
                        </div>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight mt-3 group-hover:text-blue-600 transition-colors">{{ $raffle->title }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $raffle->description ?? 'Sem descrição.' }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-slate-500 font-mono uppercase tracking-widest">
                            <span class="material-symbols-outlined text-[14px] align-middle">confirmation_number</span>
                            {{ $raffle->tickets_count }} bilhetes
                        </span>
                        <span class="text-[10px] font-mono text-slate-400">{{ $raffle->created_at->format('d/m/Y') }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 shadow-xs p-12 text-center">
                    <span class="material-symbols-outlined text-[48px] text-slate-300">casino</span>
                    <p class="text-slate-500 font-medium mt-2">Nenhuma campanha de sorteio criada.</p>
                    <p class="text-[11px] text-slate-400 font-mono uppercase tracking-widest mt-1">Crie sua primeira campanha para começar</p>
                </div>
            @endforelse
        </div>

        @if($raffles->hasPages())
            <div class="mt-6">{{ $raffles->links() }}</div>
        @endif
    </div>

    <!-- Modal: Criar Campanha -->
    <div id="modal-raffle-create" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="document.getElementById('modal-raffle-create').classList.add('hidden'); document.body.style.overflow = '';"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative animate-reveal-up">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Nova Campanha de Sorteio</h3>
                    <button type="button" onclick="document.getElementById('modal-raffle-create').classList.add('hidden'); document.body.style.overflow = '';" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-slate-400">close</span>
                    </button>
                </div>
                <form action="{{ route('raffles.store') }}" method="POST" enctype="multipart/form-data" hx-boost="false" class="p-6 space-y-5">
                    @csrf
                    
                    @if($errors->any())
                        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-600 rounded-lg text-sm font-bold mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Título da Campanha</label>
                        <input type="text" name="title" required class="input-neo" placeholder="Ex: Sorteio de Natal 2026">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" rows="2" class="input-neo" placeholder="Descrição opcional"></textarea>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome do Prêmio</label>
                        <input type="text" name="prize_name" required class="input-neo" placeholder="Ex: Kit Barba Premium">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição do Prêmio</label>
                        <textarea name="prize_description" rows="2" class="input-neo" placeholder="Detalhe do prêmio"></textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Imagem do Sorteio</label>
                        <input type="file" name="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer border border-slate-200 rounded-lg">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Data de Encerramento (Opcional)</label>
                        <input type="datetime-local" name="ends_at" class="input-neo text-sm">
                    </div>

                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer mb-3">
                            <input type="checkbox" name="is_auto_draw" class="rounded border-slate-300 text-blue-600 shadow-xs focus:ring-blue-500" onchange="document.getElementById('auto-draw-date').style.display = this.checked ? 'block' : 'none'">
                            <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest font-mono">Agendar Sorteio Automático</span>
                        </label>
                        <div id="auto-draw-date" style="display: none;">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Data e Hora do Sorteio</label>
                            <input type="datetime-local" name="draw_scheduled_at" class="input-neo text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="document.getElementById('modal-raffle-create').classList.add('hidden'); document.body.style.overflow = '';" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">Criar Campanha</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($errors->any())
        <script>
            (function() {
                var openModal = function() {
                    var el = document.getElementById('modal-raffle-create');
                    if(el) {
                        el.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                };
                // Tenta imediatamente e também no DOMContentLoaded
                openModal();
                document.addEventListener('DOMContentLoaded', openModal);
            })();
        </script>
    @endif

</x-app-layout>
