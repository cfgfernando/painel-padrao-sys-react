<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Leads & Mensagens de Contato</h2>
                <p class="text-sm text-gray-500 mt-1">Gerencie as mensagens recebidas através das Landing Pages do portal.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filtros por Status (Tabs) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.leads.index') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ !$status ? 'bg-[#1c2434] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Todos <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-opacity-20 bg-white text-gray-800">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('admin.leads.index', ['status' => 'new']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ $status === 'new' ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                    Novos <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-amber-200 text-amber-900">{{ $counts['new'] }}</span>
                </a>
                <a href="{{ route('admin.leads.index', ['status' => 'read']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ $status === 'read' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                    Lidos <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-blue-200 text-blue-900">{{ $counts['read'] }}</span>
                </a>
                <a href="{{ route('admin.leads.index', ['status' => 'archived']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ $status === 'archived' ? 'bg-gray-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Arquivados <span class="ml-1 px-2 py-0.5 text-xs rounded-full bg-gray-300 text-gray-800">{{ $counts['archived'] }}</span>
                </a>
            </div>
        </div>

        <!-- Tabela de Leads -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Nome / Contato</th>
                            <th class="py-3.5 px-4">Assunto</th>
                            <th class="py-3.5 px-4">Data de Envio</th>
                            <th class="py-3.5 px-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $lead->status === 'new' ? 'font-medium bg-amber-50/20' : '' }}">
                                <td class="py-3.5 px-4">
                                    @if($lead->status === 'new')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span> Novo
                                        </span>
                                    @elseif($lead->status === 'read')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            Lido
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                            Arquivado
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-gray-800">{{ $lead->name }}</div>
                                    <div class="text-xs text-gray-500 flex items-center gap-2 mt-0.5">
                                        <span><i class="fas fa-envelope mr-1 text-gray-400"></i>{{ $lead->email }}</span>
                                        @if($lead->phone)
                                            <span>• <i class="fas fa-phone mr-1 text-gray-400"></i>{{ $lead->phone }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-700">
                                    <div class="truncate max-w-xs">{{ $lead->subject ?? 'Sem assunto' }}</div>
                                    <div class="text-xs text-gray-400 truncate max-w-xs mt-0.5">{{ Str::limit($lead->message, 50) }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-500 text-xs">
                                    {{ $lead->created_at->format('d/m/Y H:i') }}
                                    <span class="block text-gray-400">{{ $lead->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="{{ route('admin.leads.show', $lead) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-[#1c2434] text-white text-xs font-semibold rounded-lg hover:bg-gray-800 transition-colors">
                                        <i class="fas fa-eye mr-1.5"></i> Ver Mensagem
                                    </a>
                                    <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir esta mensagem?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 transition-colors">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p class="text-sm">Nenhuma mensagem encontrada nesta categoria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leads->hasPages())
                <div class="p-4 border-t border-gray-100 bg-gray-50">
                    {{ $leads->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
