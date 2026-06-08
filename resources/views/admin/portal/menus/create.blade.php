<x-app-layout>
    @section('title', isset($menu) ? 'Editar Menu' : 'Novo Menu')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ isset($menu) ? 'Editar Menu' : 'Novo Menu' }}</h2>
                <p class="text-slate-500 mt-1 font-medium">{{ isset($menu) ? 'Atualize as informações deste link de navegação.' : 'Adicione um novo link ao portal público.' }}</p>
            </div>
            <a href="{{ route('admin.portal.menus.index') }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold shadow-xs hover:bg-slate-200 transition-all">
                Voltar
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
            <form action="{{ isset($menu) ? route('admin.portal.menus.update', $menu) : route('admin.portal.menus.store') }}" method="POST" class="p-6">
                @csrf
                @if(isset($menu))
                    @method('PUT')
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Label (Texto do Botão)</label>
                        <input type="text" name="label" value="{{ old('label', $menu->label ?? '') }}" required placeholder="Ex: Serviços" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>
                    
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1">URL / Âncora</label>
                        <input type="text" name="url" value="{{ old('url', $menu->url ?? '') }}" required placeholder="Ex: https://... ou /servicos ou #hash" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                        <p class="text-xs text-slate-400 mt-1">Pode ser um link absoluto (https://) ou o caminho/âncora dentro do site.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Posição no Portal</label>
                        <select name="position" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                            <option value="header_left" {{ old('position', $menu->position ?? '') == 'header_left' ? 'selected' : '' }}>Header Desktop Esquerdo</option>
                            <option value="header_right" {{ old('position', $menu->position ?? '') == 'header_right' ? 'selected' : '' }}>Header Desktop Direito</option>
                            <option value="mobile_bottom" {{ old('position', $menu->position ?? '') == 'mobile_bottom' ? 'selected' : '' }}>Menu Mobile Inferior (Requer Ícone)</option>
                            <option value="footer" {{ old('position', $menu->position ?? '') == 'footer' ? 'selected' : '' }}>Rodapé (Seção Explorar)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Ícone (Material Symbols)</label>
                        <input type="text" name="icon" value="{{ old('icon', $menu->icon ?? '') }}" placeholder="Ex: home, lock, shopping_bag" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                        <p class="text-xs text-slate-400 mt-1">Utilizado primariamente na barra inferior Mobile.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Ordem de Exibição</label>
                        <input type="number" name="order" value="{{ old('order', $menu->order ?? 0) }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Comportamento (Target)</label>
                        <select name="target" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                            <option value="_self" {{ old('target', $menu->target ?? '') == '_self' ? 'selected' : '' }}>Mesma Aba</option>
                            <option value="_blank" {{ old('target', $menu->target ?? '') == '_blank' ? 'selected' : '' }}>Nova Aba</option>
                        </select>
                    </div>

                    <div class="col-span-1 md:col-span-2 mt-4">
                        <label class="flex items-center cursor-pointer gap-2">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $menu->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                            <span class="text-sm font-bold text-slate-700">Menu Ativo (Exibir no site)</span>
                        </label>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">
                        {{ isset($menu) ? 'Salvar Alterações' : 'Criar Menu' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
