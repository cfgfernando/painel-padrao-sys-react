<x-app-layout>
    @section('title', 'Serviços')

    <div class="space-y-6 animate-reveal-up">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Serviços</h2>
                <p class="text-slate-500 mt-1 font-medium">Catálogo de serviços da barbearia.</p>
            </div>
            <button onclick="openModal('modal-service-create')" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add_circle</span> Novo Serviço
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($services as $service)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex justify-between items-start">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">content_cut</span>
                        </div>
                        <div class="flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button onclick='editService(@json($service))' class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-all">
                                <span class="material-symbols-outlined text-[14px]">edit</span>
                            </button>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Remover serviço?')">
                                @csrf @method('DELETE')
                                <button class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-all">
                                    <span class="material-symbols-outlined text-[14px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight mt-3">{{ $service->name }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $service->description ?? 'Sem descrição.' }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-sm font-extrabold text-blue-600 font-mono">{{ $service->formatted_price }}</span>
                        <span class="text-[10px] font-bold text-slate-500 font-mono bg-slate-50 px-2 py-0.5 rounded border border-slate-200">{{ $service->formatted_duration }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 shadow-xs p-12 text-center">
                    <span class="material-symbols-outlined text-[48px] text-slate-300">content_cut</span>
                    <p class="text-slate-500 font-medium mt-2">Nenhum serviço cadastrado.</p>
                </div>
            @endforelse
        </div>

        @if($services->hasPages())
            <div class="mt-6">{{ $services->links() }}</div>
        @endif
    </div>

    <!-- Modal: Criar Serviço -->
    <div id="modal-service-create" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-service-create')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative animate-reveal-up">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Novo Serviço</h3>
                    <button onclick="closeModal('modal-service-create')" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-slate-400">close</span>
                    </button>
                </div>
                <form action="{{ route('services.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome</label>
                        <input type="text" name="name" required class="input-neo" placeholder="Ex: Corte Degradê">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" rows="2" class="input-neo" placeholder="Opcional"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Duração (min)</label>
                            <input type="number" name="duration_minutes" required value="30" min="5" max="480" class="input-neo font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Preço (R$)</label>
                            <input type="text" name="price" required class="input-neo mask-money font-mono font-money" placeholder="0,00">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" checked class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-slate-700">Ativo</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-service-create')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Serviço -->
    <div id="modal-service-edit" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-service-edit')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative animate-reveal-up">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Editar Serviço</h3>
                    <button onclick="closeModal('modal-service-edit')" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-slate-400">close</span>
                    </button>
                </div>
                <form id="form-service-edit" method="POST" class="p-6 space-y-5">
                    @csrf @method('PUT')
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome</label>
                        <input type="text" name="name" id="edit-s-name" required class="input-neo">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" id="edit-s-desc" rows="2" class="input-neo"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Duração (min)</label>
                            <input type="number" name="duration_minutes" id="edit-s-duration" required min="5" max="480" class="input-neo font-mono">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Preço (R$)</label>
                            <input type="text" name="price" id="edit-s-price" required class="input-neo mask-money font-mono font-money">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" id="edit-s-active" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-slate-700">Ativo</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-service-edit')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div id="flash-success" class="fixed bottom-6 right-6 z-[110] bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-bold flex items-center gap-2 animate-reveal-up">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            {{ session('success') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-success')?.remove(), 4000);</script>
    @endif

    @push('scripts')
    <script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.style.overflow = ''; }

    function editService(s) {
        document.getElementById('edit-s-name').value = s.name;
        document.getElementById('edit-s-desc').value = s.description || '';
        document.getElementById('edit-s-duration').value = s.duration_minutes;
        document.getElementById('edit-s-price').value = parseFloat(s.price).toFixed(2).replace('.', ',');
        document.getElementById('edit-s-active').checked = s.is_active;
        document.getElementById('form-service-edit').action = '/services/' + s.id;
        openModal('modal-service-edit');
    }
    </script>
    @endpush
</x-app-layout>
