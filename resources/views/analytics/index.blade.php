@extends('layouts.app')

@section('title', 'Analytics & Relatórios')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Analytics & Relatórios</h1>
            <p class="text-sm text-gray-500">Métricas de clientes e engajamento em sorteios (Cache: Redis).</p>
        </div>
    </div>

    <!-- Cards de Resumo -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 bg-blue-50 rounded-xl mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total de Clientes</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $metrics['total_clients'] }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 bg-green-50 rounded-xl mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Novos Clientes (Mês)</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $metrics['new_clients'] }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 bg-purple-50 rounded-xl mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total de Sorteios</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $metrics['total_raffles'] }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
            <div class="p-4 bg-amber-50 rounded-xl mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Bilhetes Emitidos</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $metrics['total_tickets'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Gráfico: Evolução de Clientes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Evolução de Novos Clientes (Últimos 30 dias)</h3>
            <canvas id="growthChart" height="250"></canvas>
        </div>

        <!-- Tabela: Detalhamento Sorteios -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Engajamento nos Sorteios Recentes</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                            <th class="px-4 py-3 rounded-l-lg">Sorteio</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right rounded-r-lg">Bilhetes Gerados</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($ticketsByRaffle as $raffle)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $raffle['raffle_name'] }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    @php
                                        $statusColors = [
                                            'draft' => 'bg-slate-100 text-slate-700',
                                            'scheduled' => 'bg-blue-100 text-blue-700',
                                            'in_progress' => 'bg-amber-100 text-amber-700',
                                            'finished' => 'bg-green-100 text-green-700',
                                            'cancelled' => 'bg-rose-100 text-rose-700'
                                        ];
                                        
                                        $statusLabels = [
                                            'draft' => 'RASCUNHO',
                                            'scheduled' => 'AGENDADO',
                                            'in_progress' => 'EM ANDAMENTO',
                                            'finished' => 'FINALIZADO',
                                            'cancelled' => 'CANCELADO'
                                        ];
                                        
                                        $rawStatus = strtolower($raffle['status']);
                                        $statusColor = $statusColors[$rawStatus] ?? 'bg-slate-100 text-slate-700';
                                        $statusLabel = $statusLabels[$rawStatus] ?? strtoupper($rawStatus);
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-amber-600">
                                    {{ $raffle['tickets_count'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const growthData = @json($clientsGrowth);
        
        const labels = growthData.map(item => {
            const dateParts = item.date.split('-');
            return `${dateParts[2]}/${dateParts[1]}`;
        });
        const counts = growthData.map(item => item.count);

        const ctx = document.getElementById('growthChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Novos Cadastros',
                    data: counts,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: true, color: '#f1f5f9' },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
