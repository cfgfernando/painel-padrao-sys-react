@extends('layouts.app')

@section('title', 'Editar Agendamento')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Editar Agendamento</h1>
        <a href="{{ route('appointments.index') }}" class="text-gray-500 hover:text-gray-700 font-medium transition-colors">
            &larr; Voltar
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Cliente (Apenas Leitura no Edit) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cliente</label>
                    <input type="text" value="{{ $appointment->client->name }} ({{ $appointment->client->phone }})" class="w-full rounded-lg border-gray-200 bg-gray-50 text-gray-500 py-2.5 cursor-not-allowed" disabled>
                </div>

                <!-- Profissional -->
                <div>
                    <label for="professional_id" class="block text-sm font-semibold text-gray-700 mb-2">Profissional</label>
                    <select name="professional_id" id="professional_id" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                        @foreach($professionals as $prof)
                            <option value="{{ $prof->id }}" {{ old('professional_id', $appointment->professional_id) == $prof->id ? 'selected' : '' }}>
                                {{ $prof->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('professional_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Serviço -->
                <div>
                    <label for="service_id" class="block text-sm font-semibold text-gray-700 mb-2">Serviço</label>
                    <select name="service_id" id="service_id" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} - {{ $service->formatted_price }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Data e Hora -->
                <div>
                    <label for="scheduled_at" class="block text-sm font-semibold text-gray-700 mb-2">Data e Hora</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at', $appointment->scheduled_at->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                    @error('scheduled_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <!-- Status -->
                <div class="md:col-span-2">
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status do Agendamento</label>
                    <select name="status" id="status" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                        <option value="scheduled" {{ old('status', $appointment->status) === 'scheduled' ? 'selected' : '' }}>AGENDADO (Ativo)</option>
                        <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>CONCLUÍDO</option>
                        <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>CANCELADO</option>
                    </select>
                    @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Observações -->
            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Observações</label>
                <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 flex justify-between items-center border-t border-gray-100">
                <button type="button" onclick="if(confirm('Tem certeza que deseja excluir/cancelar este agendamento?')) document.getElementById('delete-form').submit();" class="px-6 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-full transition-colors">
                    Excluir
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('appointments.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-[#3b82f6] text-white font-semibold rounded-full hover:bg-blue-700 transition-colors shadow-sm">
                        Atualizar Agendamento
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-form" action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
