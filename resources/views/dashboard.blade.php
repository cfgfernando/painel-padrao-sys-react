<x-app-layout>
    @section('title', 'Dashboard Analytics')

    <div class="space-y-8 animate-reveal-up">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-[#1c2434] tracking-tight">Analytics Dashboard</h2>
                <p class="text-[#8a99af] mt-1 font-medium">Visão geral do sistema de clientes e performance de sorteios.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.location.reload()" class="px-4 py-2.5 bg-[#f59e0b] hover:bg-[#d97706] text-white rounded-lg text-sm font-bold shadow-xs transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    Atualizar Dados
                </button>
            </div>
        </div>

        <!-- 4 Cartões de Resumo (Bento Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total de Clientes -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm transition-all hover:shadow-md duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Total de Clientes</p>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">groups</span>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-[#1c2434] font-mono tracking-tight">{{ number_format($totalClients) }}</span>
                </div>
            </div>

            <!-- Card 2: Novos Clientes (Mês Atual) -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm transition-all hover:shadow-md duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Novos Clientes (Mês)</p>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-[#1c2434] font-mono tracking-tight">{{ number_format($newClientsMonth) }}</span>
                    @if($newClientsMonth > 0)
                        <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded-full border border-emerald-200 font-mono uppercase">+ Crescimento</span>
                    @endif
                </div>
            </div>

            <!-- Card 3: Sorteios Ativos -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm transition-all hover:shadow-md duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Sorteios Ativos</p>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">local_activity</span>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-[#1c2434] font-mono tracking-tight">{{ number_format($activeRafflesCount) }}</span>
                </div>
            </div>

            <!-- Card 4: Sorteios Finalizados -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm transition-all hover:shadow-md duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Sorteios Finalizados</p>
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">emoji_events</span>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-[#1c2434] font-mono tracking-tight">{{ number_format($totalRaffles) }}</span>
                </div>
            </div>
        </div>

        <!-- Seção do Gráfico -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mt-8">
            <h3 class="text-base font-extrabold text-[#1c2434] tracking-tight mb-4">Evolução Mensal (Clientes vs Bilhetes Gerados)</h3>
            <div class="relative h-[300px] w-full">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Tabelas de Dados -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
            <!-- Top 5 Clientes -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition-all hover:shadow-md duration-300 flex flex-col h-full">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="text-base font-extrabold text-[#1c2434] tracking-tight">Top 5 Clientes (Por Bilhetes)</h3>
                    <a href="{{ route('clients.index') }}" class="text-[10px] font-bold text-[#f59e0b] hover:text-[#d97706] transition-colors uppercase tracking-widest font-mono flex items-center gap-1">
                        Ver Todos
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse h-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Cliente</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono">Categoria</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest font-mono text-right">Bilhetes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($topClients as $client)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center font-bold text-[10px] font-mono shrink-0">
                                                {{ strtoupper(substr($client->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-gray-800 truncate">{{ $client->name }}</p>
                                                <p class="text-[10px] text-gray-500 truncate mt-0.5">{{ $client->formatted_phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        @if($client->category === 'vip_monthly')
                                            <span class="text-[9px] bg-amber-50 text-amber-700 font-bold px-2 py-0.5 rounded-full border border-amber-200 font-mono uppercase">{{ $client->category_label }}</span>
                                        @else
                                            <span class="text-[9px] bg-gray-100 text-gray-600 font-bold px-2 py-0.5 rounded-full border border-gray-200 font-mono uppercase">{{ $client->category_label }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-[12px] font-mono font-extrabold text-[#1c2434]">
                                        {{ number_format($client->tickets_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-[11px] text-gray-400 font-mono uppercase tracking-widest">Nenhum cliente com bilhetes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <!-- Sorteios Ativos -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition-all hover:shadow-md duration-300">
                    <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-base font-extrabold text-[#1c2434] tracking-tight">Sorteios Ativos</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-50">
                                @forelse($activeRaffles as $raffle)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-3.5">
                                            <p class="text-sm font-bold text-gray-800">{{ $raffle->title }}</p>
                                            <p class="text-[10px] text-gray-500 mt-0.5">Prêmio: {{ $raffle->prize_name }}</p>
                                        </td>
                                        <td class="px-6 py-3.5 text-right">
                                            <div class="inline-flex flex-col items-end">
                                                <span class="text-[12px] font-mono font-extrabold text-[#f59e0b]">{{ number_format($raffle->tickets_count) }} bilhetes</span>
                                                <span class="text-[9px] font-medium text-gray-400 mt-0.5">em jogo</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-8 text-center text-[11px] text-gray-400 font-mono uppercase tracking-widest">Nenhum sorteio ativo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Últimos Ganhadores -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition-all hover:shadow-md duration-300">
                    <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                        <h3 class="text-base font-extrabold text-[#1c2434] tracking-tight">Últimos Ganhadores</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recentFinishedRaffles as $raffle)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-3.5">
                                            <p class="text-sm font-bold text-emerald-700">{{ $raffle->winnerTicket->client->name ?? 'Ganhador Desconhecido' }}</p>
                                            <p class="text-[10px] text-gray-500 mt-0.5">Sorteio: {{ $raffle->title }}</p>
                                        </td>
                                        <td class="px-6 py-3.5 text-right">
                                            <div class="inline-flex flex-col items-end">
                                                <span class="text-[10px] font-mono font-bold text-gray-600 border border-gray-200 px-1.5 py-0.5 rounded bg-white">#{{ $raffle->winnerTicket->ticket_number ?? 'N/A' }}</span>
                                                <span class="text-[9px] font-medium text-gray-400 mt-1">{{ $raffle->drawn_at?->format('d/m/Y') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-8 text-center text-[11px] text-gray-400 font-mono uppercase tracking-widest">Nenhum sorteio finalizado ainda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Inicialização do Gráfico -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initDashboardChart();
        });

        // Re-inicializa no HTMX after swap caso a dashboard seja acessada via SPA
        document.body.addEventListener('htmx:afterSwap', function(event) {
            if(document.getElementById('monthlyChart')) {
                initDashboardChart();
            }
        });

        function initDashboardChart() {
            const ctx = document.getElementById('monthlyChart');
            if(!ctx) return;
            
            // Destruir gráfico anterior se existir para evitar conflitos no SPA
            if(window.dashboardChartInstance) {
                window.dashboardChartInstance.destroy();
            }

            const chartData = @json($chartData);

            window.dashboardChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Bilhetes Gerados',
                            data: chartData.tickets,
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Novos Clientes',
                            data: chartData.clients,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    family: "'Libre Franklin', sans-serif",
                                    weight: '600'
                                },
                                color: '#1c2434'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1c2434',
                            titleFont: { family: "'Libre Franklin', sans-serif", size: 13 },
                            bodyFont: { family: "'Libre Franklin', sans-serif", size: 12 },
                            padding: 12,
                            cornerRadius: 8,
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { family: "'Libre Franklin', sans-serif" },
                                color: '#8a99af'
                            }
                        },
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Bilhetes',
                                color: '#8a99af',
                                font: { family: "'Libre Franklin', sans-serif" }
                            },
                            grid: { borderDash: [4, 4], color: '#f1f5f9' },
                            ticks: { font: { family: "'Libre Franklin', sans-serif" }, color: '#8a99af', precision: 0 }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Clientes',
                                color: '#8a99af',
                                font: { family: "'Libre Franklin', sans-serif" }
                            },
                            grid: { drawOnChartArea: false },
                            ticks: { font: { family: "'Libre Franklin', sans-serif" }, color: '#8a99af', precision: 0 }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
