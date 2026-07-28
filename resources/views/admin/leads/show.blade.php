<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.leads.index') }}" class="p-2 rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Detalhes da Mensagem / Lead</h2>
                    <p class="text-sm text-gray-500">Recebido em {{ $lead->created_at->format('d/m/Y \à\s H:i') }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <form action="{{ route('admin.leads.update-status', $lead) }}" method="POST" class="inline-flex">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $lead->status === 'archived' ? 'read' : 'archived' }}">
                    <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-archive mr-1.5"></i> {{ $lead->status === 'archived' ? 'Desarquivar' : 'Arquivar' }}
                    </button>
                </form>

                <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="inline-flex" onsubmit="return confirm('Tem certeza que deseja excluir esta mensagem?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-100 transition-colors">
                        <i class="fas fa-trash-alt mr-1.5"></i> Excluir
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detalhes Principais -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <div>
                        <span class="text-xs uppercase font-semibold text-gray-400">Assunto</span>
                        <h3 class="text-xl font-bold text-gray-800">{{ $lead->subject ?? 'Sem assunto informado' }}</h3>
                    </div>
                    <div>
                        @if($lead->status === 'new')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-[#1351b4] border border-blue-200">Novo</span>
                        @elseif($lead->status === 'read')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Lido</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 border border-gray-200">Arquivado</span>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-xs uppercase font-semibold text-gray-400">Mensagem</span>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg text-gray-800 whitespace-pre-line leading-relaxed text-sm border border-gray-100">
                        {{ $lead->message }}
                    </div>
                </div>
            </div>

            <!-- Anotações Internas -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h4 class="font-bold text-gray-800 text-base mb-3 flex items-center">
                    <i class="fas fa-sticky-note text-amber-500 mr-2"></i> Anotações Internas da Equipe
                </h4>
                <form action="{{ route('admin.leads.update-status', $lead) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $lead->status }}">
                    <textarea name="notes" rows="3" class="w-full text-sm rounded-lg border-gray-200 focus:border-amber-500 focus:ring-amber-500" placeholder="Adicione notas sobre o atendimento desse lead (ex: 'Respondido via WhatsApp em 28/07')...">{{ $lead->notes }}</textarea>
                    <div class="mt-3 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-[#f59e0b] hover:bg-[#d97706] text-white text-xs font-semibold rounded-lg transition-colors">
                            Salvar Anotação
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar do Remetente -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <h4 class="font-bold text-gray-800 border-b border-gray-100 pb-3">Informações do Remetente</h4>
                
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 block font-semibold">NOME</span>
                        <span class="font-semibold text-gray-800">{{ $lead->name }}</span>
                    </div>

                    <div>
                        <span class="text-xs text-gray-400 block font-semibold">E-MAIL</span>
                        <a href="mailto:{{ $lead->email }}" class="text-amber-600 hover:underline font-medium">{{ $lead->email }}</a>
                    </div>

                    @if($lead->phone)
                        <div>
                            <span class="text-xs text-gray-400 block font-semibold">TELEFONE / WHATSAPP</span>
                            <a href="https://wa.me/55{{ preg_replace('/\D/', '', $lead->phone) }}" target="_blank" class="text-green-600 hover:underline font-medium flex items-center mt-0.5">
                                <i class="fab fa-whatsapp mr-1.5 text-lg"></i> {{ $lead->phone }}
                            </a>
                        </div>
                    @endif

                    @if($lead->ip_address)
                        <div class="pt-2 border-t border-gray-100 text-xs text-gray-400">
                            <span>IP de Origem: {{ $lead->ip_address }}</span>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <a href="mailto:{{ $lead->email }}?subject=Re: {{ urlencode($lead->subject ?? 'Contato') }}" 
                       class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-[#1c2434] text-white text-xs font-bold rounded-lg hover:bg-gray-800 transition-colors">
                        <i class="fas fa-reply mr-2"></i> Responder por E-mail
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
