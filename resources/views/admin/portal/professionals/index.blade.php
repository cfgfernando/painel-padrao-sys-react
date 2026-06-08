<x-app-layout>
    @section('title', 'Os Artífices')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Os Artífices</h2>
                <p class="text-slate-500 mt-1 font-medium">Gestão da equipe exibida no Portal Público.</p>
            </div>
            <a href="{{ route('admin.portal.professionals.create') }}" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Novo Artífice
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-lg text-sm font-bold mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Ordem</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Profissional</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cargo</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Status</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($professionals as $prof)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-mono text-sm text-slate-600">{{ $prof->order }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($prof->image_path)
                                            <img src="{{ $prof->image_path }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100 border border-slate-200">
                                        @else
                                            <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center border border-slate-200">
                                                <span class="material-symbols-outlined text-slate-400">person</span>
                                            </div>
                                        @endif
                                        <span class="text-sm font-bold text-slate-800">{{ $prof->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 font-mono">{{ $prof->role }}</td>
                                <td class="px-6 py-4">
                                    @if($prof->is_active)
                                        <span class="bg-emerald-50 text-emerald-600 font-bold px-2 py-1 rounded-md text-[10px] uppercase font-mono border border-emerald-200">Ativo</span>
                                    @else
                                        <span class="bg-slate-100 text-slate-500 font-bold px-2 py-1 rounded-md text-[10px] uppercase font-mono border border-slate-200">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.portal.professionals.edit', $prof) }}" class="p-1.5 bg-blue-50 text-blue-600 rounded hover:bg-blue-100 border border-blue-200 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </a>
                                        <form action="{{ route('admin.portal.professionals.destroy', $prof) }}" method="POST" onsubmit="return confirm('Tem certeza?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-rose-50 text-rose-600 rounded hover:bg-rose-100 border border-rose-200 transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 font-medium">Nenhum artífice cadastrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
