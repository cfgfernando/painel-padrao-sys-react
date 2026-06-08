<x-app-layout>
    @section('title', isset($professional) ? 'Editar Artífice' : 'Novo Artífice')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ isset($professional) ? 'Editar Artífice' : 'Novo Artífice' }}</h2>
                <p class="text-slate-500 mt-1 font-medium">{{ isset($professional) ? 'Atualize as informações do profissional no portal.' : 'Adicione um novo profissional para exibir no portal.' }}</p>
            </div>
            <a href="{{ route('admin.portal.professionals.index') }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold shadow-xs hover:bg-slate-200 transition-all">
                Voltar
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-2xl">
            <form action="{{ isset($professional) ? route('admin.portal.professionals.update', $professional) : route('admin.portal.professionals.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @if(isset($professional))
                    @method('PUT')
                @endif
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">Nome</label>
                        <input type="text" name="name" value="{{ old('name', $professional->name ?? '') }}" required placeholder="Ex: John Doe" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>
                    
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">Cargo</label>
                        <input type="text" name="role" value="{{ old('role', $professional->role ?? '') }}" required placeholder="Ex: Mestre Barbeiro" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">URL do Agendamento</label>
                        <input type="url" name="booking_url" value="{{ old('booking_url', $professional->booking_url ?? '') }}" placeholder="Link para o sistema de agendamento (opicional)" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">Ordem</label>
                        <input type="number" name="order" value="{{ old('order', $professional->order ?? 0) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    </div>

                    <div class="flex items-center mt-4 mb-4">
                        <label class="flex items-center cursor-pointer gap-2">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $professional->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Artífice Ativo (Exibir no Portal)</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1">Foto (Retrato)</label>
                        <div class="flex items-center gap-4">
                            @if(isset($professional) && $professional->image_path)
                                <img src="{{ $professional->image_path }}" class="w-16 h-16 rounded-lg object-cover border border-slate-200">
                            @endif
                            <input type="file" name="image" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all">
                        {{ isset($professional) ? 'Salvar Alterações' : 'Cadastrar Artífice' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
