<x-app-layout>
    @section('title', 'Campos: ' . $section->title)

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <a href="{{ route('admin.portal.sections.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 mb-2 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Voltar para Seções
                </a>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight font-libre">
                    Campos da Seção: <span class="text-blue-600">{{ $section->title }}</span>
                </h2>
                <p class="text-slate-500 mt-1 font-medium font-libre">Gerencie as configurações e inputs exibidos nesta aba.</p>
            </div>
            <x-button type="button" onclick="openCreateModal()" variant="primary">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Novo Campo
            </x-button>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-lg text-sm font-bold mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-600 rounded-lg text-sm font-bold mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-card class="!p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Label (Rótulo)</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Chave (Key)</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Tipo</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($section->settings as $setting)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-slate-800">{{ $setting->label ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm text-slate-500">{{ $setting->key }}</td>
                                <td class="px-6 py-4">
                                    @if($setting->type === 'image')
                                        <x-badge variant="danger">Imagem</x-badge>
                                    @elseif($setting->type === 'url')
                                        <x-badge variant="info">URL/Link</x-badge>
                                    @elseif($setting->type === 'text')
                                        <x-badge variant="warning">Texto Longo</x-badge>
                                    @else
                                        <x-badge variant="success">Texto Curto</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.portal.sections.fields.destroy', $setting) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir este campo? O valor salvo será perdido e não será mais exibido no portal caso ele dependa desta chave.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Excluir" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500 text-sm font-medium">Nenhum campo configurado nesta seção.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <!-- Create Field Modal -->
    <div id="createModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeCreateModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight font-sans">Novo Campo</h3>
                    <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form action="{{ route('admin.portal.sections.fields.store', $section) }}" method="POST">
                    @csrf
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">Rótulo (Label)</label>
                            <input type="text" name="label" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all font-sans" placeholder="Ex: Título da Sessão">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">Chave (Key Única)</label>
                            <input type="text" name="key" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all font-mono" placeholder="Ex: hero_title">
                            <p class="text-xs text-slate-500 mt-1 font-sans">Será usada no código do portal para puxar o valor.</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">Tipo de Campo</label>
                            <select name="type" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all font-sans">
                                <option value="string">Texto Curto</option>
                                <option value="text">Texto Longo (Área de Texto)</option>
                                <option value="image">Imagem</option>
                                <option value="url">Link / URL</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <x-button type="button" onclick="closeCreateModal()" variant="tertiary">Cancelar</x-button>
                        <x-button type="submit" variant="primary">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Criar Campo
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
        }
        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
        }
        
        // Auto-fill key based on label
        document.querySelector('input[name="label"]').addEventListener('input', function(e) {
            const keyInput = document.querySelector('input[name="key"]');
            if(!keyInput.dataset.modified) {
                let text = e.target.value.toLowerCase();
                text = text.replace(/[àáâãäå]/g, 'a').replace(/[èéêë]/g, 'e').replace(/[ìíîï]/g, 'i').replace(/[òóôõö]/g, 'o').replace(/[ùúûü]/g, 'u').replace(/[ç]/g, 'c');
                text = text.replace(/[^a-z0-9_ -]/g, '').replace(/\s+/g, '_').replace(/-+/g, '_');
                keyInput.value = text;
            }
        });

        document.querySelector('input[name="key"]').addEventListener('input', function(e) {
            e.target.dataset.modified = true;
        });
    </script>
</x-app-layout>
