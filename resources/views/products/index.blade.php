<x-app-layout>
    @section('title', 'Produtos')

    <div class="space-y-6 animate-reveal-up">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Produtos</h2>
                <p class="text-slate-500 mt-1 font-medium">Catálogo de produtos para venda.</p>
            </div>
            <button onclick="openModal('modal-product-create')" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add_circle</span> Novo Produto
            </button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Total</p>
                <p class="text-2xl font-extrabold text-slate-900 font-mono mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest font-mono">Disponível</p>
                <p class="text-2xl font-extrabold text-emerald-600 font-mono mt-1">{{ $stats['available'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest font-mono">Últimas Un.</p>
                <p class="text-2xl font-extrabold text-amber-600 font-mono mt-1">{{ $stats['low'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest font-mono">Esgotado</p>
                <p class="text-2xl font-extrabold text-rose-600 font-mono mt-1">{{ $stats['out_of_stock'] }}</p>
            </div>
        </div>

        <!-- Grid de Produtos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($products as $product)
                @php $color = $product->stock_status_color; @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="flex justify-between items-start">
                        <span class="text-[9px] bg-{{ $color }}-50 text-{{ $color }}-700 font-bold px-2.5 py-0.5 rounded-full border border-{{ $color }}-200 font-mono uppercase">{{ $product->stock_status_label }}</span>
                        <div class="flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button onclick='editProduct(@json($product))' class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-all">
                                <span class="material-symbols-outlined text-[14px]">edit</span>
                            </button>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Remover produto?')">
                                @csrf @method('DELETE')
                                <button class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-all">
                                    <span class="material-symbols-outlined text-[14px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight mt-3">{{ $product->name }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $product->description ?? 'Sem descrição.' }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-sm font-extrabold text-blue-600 font-mono">{{ $product->formatted_price }}</span>
                        <span class="text-[10px] font-bold text-{{ $color }}-700 font-mono bg-{{ $color }}-50 px-2 py-0.5 rounded border border-{{ $color }}-200">
                            {{ $product->stock_quantity }} un.
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 shadow-xs p-12 text-center">
                    <span class="material-symbols-outlined text-[48px] text-slate-300">inventory_2</span>
                    <p class="text-slate-500 font-medium mt-2">Nenhum produto cadastrado.</p>
                </div>
            @endforelse
        </div>

        @if($products->hasPages())
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    </div>

    <!-- Modal: Criar Produto -->
    <div id="modal-product-create" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-product-create')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative animate-reveal-up">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Novo Produto</h3>
                    <button onclick="closeModal('modal-product-create')" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-slate-400">close</span>
                    </button>
                </div>
                <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome</label>
                        <input type="text" name="name" required class="input-neo" placeholder="Ex: Pomada Modeladora">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" rows="2" class="input-neo" placeholder="Opcional"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Preço (R$)</label>
                            <input type="text" name="price" required class="input-neo mask-money font-mono font-money" placeholder="0,00">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Estoque</label>
                            <input type="number" name="stock_quantity" required value="10" min="0" class="input-neo font-mono">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" checked class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-slate-700">Ativo</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-product-create')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Editar Produto -->
    <div id="modal-product-edit" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-product-edit')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative animate-reveal-up">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Editar Produto</h3>
                    <button onclick="closeModal('modal-product-edit')" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-slate-400">close</span>
                    </button>
                </div>
                <form id="form-product-edit" method="POST" class="p-6 space-y-5">
                    @csrf @method('PUT')
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome</label>
                        <input type="text" name="name" id="edit-p-name" required class="input-neo">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Descrição</label>
                        <textarea name="description" id="edit-p-desc" rows="2" class="input-neo"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Preço (R$)</label>
                            <input type="text" name="price" id="edit-p-price" required class="input-neo mask-money font-mono font-money">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Estoque</label>
                            <input type="number" name="stock_quantity" id="edit-p-stock" required min="0" class="input-neo font-mono">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" id="edit-p-active" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-slate-700">Ativo</span>
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-product-edit')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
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

    function editProduct(p) {
        document.getElementById('edit-p-name').value = p.name;
        document.getElementById('edit-p-desc').value = p.description || '';
        document.getElementById('edit-p-price').value = parseFloat(p.price).toFixed(2).replace('.', ',');
        document.getElementById('edit-p-stock').value = p.stock_quantity;
        document.getElementById('edit-p-active').checked = p.is_active;
        document.getElementById('form-product-edit').action = '/products/' + p.id;
        openModal('modal-product-edit');
    }
    </script>
    @endpush
</x-app-layout>
