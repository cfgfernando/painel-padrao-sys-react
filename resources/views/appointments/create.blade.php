@extends('layouts.app')

@section('title', 'Novo Agendamento')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Novo Agendamento</h1>
        <a href="{{ route('appointments.index') }}" class="text-gray-500 hover:text-gray-700 font-medium transition-colors">
            &larr; Voltar
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('appointments.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Cliente -->
                <div>
                    <label for="client_id" class="block text-sm font-semibold text-gray-700 mb-2">Cliente</label>
                    <select name="client_id" id="client_id" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                        <option value="">Selecione um cliente...</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Profissional -->
                <div>
                    <label for="professional_id" class="block text-sm font-semibold text-gray-700 mb-2">Profissional</label>
                    <select name="professional_id" id="professional_id" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                        <option value="">Selecione um profissional...</option>
                        @foreach($professionals as $prof)
                            <option value="{{ $prof->id }}" {{ old('professional_id') == $prof->id ? 'selected' : '' }}>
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
                        <option value="">Selecione um serviço...</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} - {{ $service->formatted_price }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Data e Hora -->
                <div>
                    <label for="scheduled_at" class="block text-sm font-semibold text-gray-700 mb-2">Data e Hora</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm py-2.5" required>
                    @error('scheduled_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Observações -->
            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Observações (Opcional)</label>
                <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-[#3b82f6] focus:ring-[#3b82f6] shadow-sm" placeholder="Instruções especiais do cliente...">{{ old('notes') }}</textarea>
                @error('notes') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <a href="{{ route('appointments.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 bg-[#f59e0b] text-white font-semibold rounded-full hover:bg-[#d97706] transition-colors shadow-sm">
                    Salvar Agendamento
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
