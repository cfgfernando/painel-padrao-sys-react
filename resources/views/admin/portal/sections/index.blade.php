<x-app-layout>
    @section('title', 'Estrutura do Portal')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <a href="{{ route('admin.portal.settings') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 mb-2 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Voltar para Configurações
                </a>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight font-libre">Estrutura das Seções</h2>
                <p class="text-slate-500 mt-1 font-medium font-libre">Gerencie as abas e blocos do portal público.</p>
            </div>
            <x-button type="button" onclick="openCreateModal()" variant="primary">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Nova Seção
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
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Ordem</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Nome da Seção</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Identificador</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-center">Campos</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($sections as $section)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-slate-400">#{{ $section->order }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-slate-800">{{ $section->title }}</span>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm text-slate-500">{{ $section->slug }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $section->settings_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.portal.sections.fields', $section) }}" title="Gerenciar Campos" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">list_alt</span>
                                        </a>
                                        
                                        <button type="button" onclick="openEditModal({{ $section->id }}, '{{ addslashes($section->title) }}')" title="Editar" class="p-2 text-slate-400 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </button>

                                        <form action="{{ route('admin.portal.sections.destroy', $section) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir esta seção? Todos os campos e dados dentro dela serão perdidos.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Excluir" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 text-sm font-medium">Nenhuma seção encontrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeCreateModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight font-sans">Nova Seção</h3>
                    <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form action="{{ route('admin.portal.sections.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">Nome da Seção (Aba)</label>
                        <input type="text" name="title" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all font-sans" placeholder="Ex: Informações Gerais">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <x-button type="button" onclick="closeCreateModal()" variant="tertiary">Cancelar</x-button>
                        <x-button type="submit" variant="primary">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Criar Seção
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight font-sans">Editar Seção</h3>
                    <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form id="editForm" method="POST" hx-boost="false">
                    @csrf
                    @method('PUT')
                    <div class="mb-6">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">Nome da Seção (Aba)</label>
                        <input type="text" name="title" id="editTitle" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all font-sans">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <x-button type="button" onclick="closeEditModal()" variant="tertiary">Cancelar</x-button>
                        <x-button type="submit" variant="primary">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Salvar Alterações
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
        function openEditModal(id, title) {
            const form = document.getElementById('editForm');
            form.action = `/admin/portal/sections/${id}`;
            document.getElementById('editTitle').value = title;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
