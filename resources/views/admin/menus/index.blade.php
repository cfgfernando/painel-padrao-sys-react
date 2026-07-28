@extends('layouts.app')

@section('title', 'Gerenciador de Menus')

@section('content')
<style>
    .sortable-list:empty::after {
        content: 'ARRASTE ITENS AQUI';
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100px;
        border: 2px dashed #cbd5e1;
        border-radius: 0.75rem;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 0.1em;
        width: 100%;
    }
</style>
<div class="menu-manager space-y-8 animate-reveal-up">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">ESTRUTURA DE NAVEGAÇÃO E MENUS</h2>
            <p class="text-slate-500 font-medium text-sm mt-1">Gerencie e reordene as categorias e links da barra lateral do sistema.</p>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="openModal('categoryModal')" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-extrabold tracking-wider uppercase transition-all shadow-sm cursor-pointer flex items-center gap-2">
                <i class="fas fa-folder-plus"></i>
                <span>Nova Categoria</span>
            </button>
            <button type="button" onclick="openModal('itemModal')" class="px-5 py-2.5 bg-[#1351b4] hover:bg-blue-700 text-white rounded-xl text-xs font-extrabold tracking-wider uppercase transition-all shadow-sm cursor-pointer flex items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>Novo Item</span>
            </button>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 categories-grid">
        @foreach($categories as $category)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" data-category-id="{{ $category->id }}">
                <div class="bg-slate-50 border-b border-slate-200 p-4 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="category-handle cursor-grab active:cursor-grabbing w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fas fa-layer-group text-xs"></i>
                        </div>
                        <h3 class="font-black text-slate-800 uppercase tracking-wider text-sm">{{ $category->name }}</h3>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Numeric Order Input -->
                        <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Ordem</span>
                            <input type="number" 
                                   value="{{ $category->order }}" 
                                   onchange="updateCategoryOrderByNumber({{ $category->id }}, this.value)"
                                   class="w-12 bg-transparent text-center text-xs font-black text-slate-800 focus:outline-none"
                            >
                        </div>

                        <div class="flex gap-1 border-l border-slate-200 pl-3">
                            <button type="button" onclick="editCategory({{ $category->id }}, '{{ $category->name }}', {{ $category->order }})" class="p-2 hover:bg-white rounded-lg transition-colors text-slate-400 hover:text-blue-600">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="p-4">
                    <ul class="sortable-list min-h-[120px] space-y-3 p-2 rounded-xl bg-slate-50/50" data-category-id="{{ $category->id }}">
                        @foreach($category->items as $item)
                            <li class="group bg-white border border-slate-200 p-4 rounded-xl flex items-center justify-between shadow-sm hover:shadow-md hover:border-blue-300 transition-all duration-300 cursor-default {{ !$item->is_active ? 'opacity-50 grayscale bg-slate-50' : '' }}" data-id="{{ $item->id }}">
                                <div class="flex items-center gap-4">
                                    <div class="drag-handle cursor-grab active:cursor-grabbing text-slate-300 group-hover:text-blue-600 transition-colors p-1">
                                        <i class="fas fa-grip-vertical"></i>
                                    </div>
                                    <div class="w-10 h-10 rounded-lg {{ $item->is_active ? 'bg-slate-50 text-slate-800 group-hover:bg-blue-600 group-hover:text-white' : 'bg-slate-200 text-slate-400' }} flex items-center justify-center transition-all duration-300">
                                        <i class="{{ $item->icon ?: 'fas fa-link' }}"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm tracking-tight flex items-center gap-2">
                                            {{ $item->title }}
                                            @if(!$item->is_active)
                                                <span class="text-[8px] bg-slate-200 text-slate-500 px-1.5 py-0.5 rounded uppercase font-black tracking-widest">Inativo</span>
                                            @endif
                                        </p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $item->url }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <form action="{{ route('admin.menus.toggle', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2 hover:bg-slate-50 rounded-lg {{ $item->is_active ? 'text-slate-400 hover:text-amber-500' : 'text-amber-500 hover:text-emerald-500' }} transition-colors" title="{{ $item->is_active ? 'Desativar' : 'Ativar' }}">
                                            <i class="fas {{ $item->is_active ? 'fa-eye-slash' : 'fa-eye' }} text-xs"></i>
                                        </button>
                                    </form>
                                    <button type="button" onclick="editItem({{ json_encode($item) }})" class="p-2 hover:bg-slate-50 rounded-lg text-slate-400 hover:text-blue-600 transition-colors">
                                        <i class="fas fa-pen text-xs"></i>
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" action="{{ route('admin.menus.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $item->id }})" class="p-2 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-500 transition-colors">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Novo / Editar Item -->
<div id="itemModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9999] items-center justify-center p-4 sm:p-6 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg m-auto overflow-hidden border border-slate-200 flex flex-col">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 id="itemModalTitle" class="text-lg font-extrabold text-slate-800 uppercase tracking-tight">Novo Item de Menu</h3>
            <button type="button" onclick="closeModal('itemModal')" class="text-slate-400 hover:text-slate-800 text-lg"><i class="fas fa-times"></i></button>
        </div>
        <form id="itemForm" action="{{ route('admin.menus.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="itemMethod" value="POST">
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">Categoria Pai</label>
                <select name="category_id" id="itemCategory" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">Título do Link</label>
                <input type="text" name="title" id="itemTitle" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Ex: Usuários">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">URL / Rota</label>
                    <input type="text" name="url" id="itemUrl" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="/admin/users">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">Ícone (FontAwesome)</label>
                    <input type="text" name="icon" id="itemIcon" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="fas fa-users">
                </div>
            </div>
            
            <!-- Sugestões de Ícones -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-2">Sugestões de Ícones</label>
                <div class="grid grid-cols-6 gap-2">
                    @php
                        $suggestedIcons = [
                            'fas fa-th-large', 'fas fa-users', 'fas fa-chart-line', 'fas fa-cog', 'fas fa-envelope-open-text', 'fas fa-shield-alt',
                            'fas fa-key', 'fas fa-palette', 'fas fa-fingerprint', 'fas fa-bars-staggered', 'fas fa-folder', 'fas fa-link'
                        ];
                    @endphp
                    @foreach($suggestedIcons as $icon)
                        <button type="button" onclick="selectIcon('{{ $icon }}')" class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-500 hover:shadow-sm transition-all flex items-center justify-center">
                            <i class="{{ $icon }} text-xs"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" id="itemSubmitBtn" class="w-full py-3.5 bg-[#1351b4] hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">CRIAR ITEM AGORA</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Nova / Editar Categoria -->
<div id="categoryModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9999] items-center justify-center p-4 sm:p-6 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg m-auto overflow-hidden border border-slate-200 flex flex-col">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 id="categoryModalTitle" class="text-lg font-extrabold text-slate-800 uppercase tracking-tight">Nova Categoria</h3>
            <button type="button" onclick="closeModal('categoryModal')" class="text-slate-400 hover:text-slate-800 text-lg"><i class="fas fa-times"></i></button>
        </div>
        <form id="categoryForm" action="{{ route('admin.menus.categories.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="categoryMethod" value="POST">
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">Nome da Categoria</label>
                <input type="text" name="name" id="categoryName" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Ex: Gestão de Clientes">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider block mb-1">Ordem de Exibição</label>
                <input type="number" name="order" id="categoryOrder" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Ex: 1">
            </div>
            <div class="pt-3">
                <button type="submit" id="categorySubmitBtn" class="w-full py-3.5 bg-slate-800 hover:bg-slate-900 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">CRIAR CATEGORIA</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('vendor/sortablejs/Sortable.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            
            if (id === 'categoryModal') {
                document.getElementById('categoryForm').action = '{{ route('admin.menus.categories.store') }}';
                document.getElementById('categoryMethod').value = 'POST';
                document.getElementById('categoryName').value = '';
                document.getElementById('categoryModalTitle').innerText = 'Nova Categoria';
                document.getElementById('categorySubmitBtn').innerText = 'CRIAR CATEGORIA';
            }
            if (id === 'itemModal') {
                document.getElementById('itemForm').action = '{{ route('admin.menus.store') }}';
                document.getElementById('itemMethod').value = 'POST';
                document.getElementById('itemForm').reset();
                document.getElementById('itemModalTitle').innerText = 'Novo Item de Menu';
                document.getElementById('itemSubmitBtn').innerText = 'CRIAR ITEM AGORA';
            }
        }
    }

    function editCategory(id, name, order) {
        const form = document.getElementById('categoryForm');
        form.action = `/admin/menus/categories/${id}`;
        document.getElementById('categoryMethod').value = 'PUT';
        document.getElementById('categoryName').value = name;
        document.getElementById('categoryOrder').value = order || 0;
        document.getElementById('categoryModalTitle').innerText = 'Editar Categoria';
        document.getElementById('categorySubmitBtn').innerText = 'SALVAR ALTERAÇÕES';
        openModal('categoryModal');
    }

    function editItem(item) {
        const form = document.getElementById('itemForm');
        form.action = `/admin/menus/${item.id}`;
        document.getElementById('itemMethod').value = 'PUT';
        document.getElementById('itemTitle').value = item.title;
        document.getElementById('itemUrl').value = item.url;
        document.getElementById('itemIcon').value = item.icon || '';
        document.getElementById('itemCategory').value = item.category_id;
        document.getElementById('itemModalTitle').innerText = 'Editar Item de Menu';
        document.getElementById('itemSubmitBtn').innerText = 'SALVAR ALTERAÇÕES';
        openModal('itemModal');
    }

    function selectIcon(icon) {
        document.getElementById('itemIcon').value = icon;
    }

    function confirmDelete(id) {
        if (confirm('Tem certeza que deseja excluir este item de menu?')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }

    function initSortable() {
        if (typeof Sortable === 'undefined') return;

        const categoriesGrid = document.querySelector('.categories-grid');
        if (categoriesGrid) {
            new Sortable(categoriesGrid, {
                animation: 300,
                handle: '.category-handle',
                ghostClass: 'opacity-20',
                onEnd: async (evt) => {
                    const categoryIds = Array.from(categoriesGrid.children)
                                             .map(el => el.dataset.categoryId)
                                             .filter(id => id);
                    try {
                        await window.axios.post('{{ route('admin.menus.categories.reorder') }}', { order: categoryIds });
                    } catch (e) {}
                }
            });
        }

        document.querySelectorAll('.sortable-list').forEach(el => {
            new Sortable(el, {
                group: 'menu-items',
                animation: 300,
                handle: '.drag-handle',
                ghostClass: 'opacity-20',
                onEnd: async (evt) => {
                    const itemId = evt.item.dataset.id;
                    const newCategoryId = evt.to.dataset.categoryId;
                    const itemIds = Array.from(evt.to.children).map(li => li.dataset.id).filter(id => id);
                    try {
                        await window.axios.post('{{ route('admin.menus.reorder') }}', { item_id: itemId, category_id: newCategoryId, order: itemIds });
                    } catch (e) {}
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', initSortable);
</script>
@endpush
