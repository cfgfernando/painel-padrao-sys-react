@extends('layouts.app')

@section('title', 'Agendamentos')

@section('content')
<div class="space-y-6">
    <!-- Cabeçalho -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Agendamentos</h1>
            <p class="text-sm text-gray-500">Gerencie os horários e sincronização com o Google Calendar.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('appointments.create') }}" class="px-4 py-2 bg-[#f59e0b] hover:bg-[#d97706] text-white rounded-full font-semibold transition-colors flex items-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Novo Agendamento
            </a>
        </div>
    </div>

    <!-- Tabela de Agendamentos -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase font-semibold text-gray-500">
                        <th class="px-6 py-4">Data e Hora</th>
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Profissional</th>
                        <th class="px-6 py-4">Serviço</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ $appointment->scheduled_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $appointment->client->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $appointment->professional->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $appointment->service->name }} <br>
                                <span class="text-xs text-gray-400">{{ $appointment->service->formatted_duration }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($appointment->status === 'scheduled')
                                    <span class="bg-blue-50 text-blue-600 font-medium text-xs px-2.5 py-0.5 rounded-full border border-blue-200">AGENDADO</span>
                                @elseif($appointment->status === 'completed')
                                    <span class="bg-green-50 text-green-600 font-medium text-xs px-2.5 py-0.5 rounded-full border border-green-200">CONCLUÍDO</span>
                                @else
                                    <span class="bg-red-50 text-red-600 font-medium text-xs px-2.5 py-0.5 rounded-full border border-red-200">CANCELADO</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('appointments.edit', $appointment->id) }}" class="text-[#3b82f6] hover:text-blue-800 font-medium transition-colors">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Nenhum agendamento futuro encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
