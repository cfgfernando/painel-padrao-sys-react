<x-app-layout>
    @section('title', 'Dashboard - Painel Administrativo')

    <div class="space-y-8 animate-reveal-up">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Painel de Controle</h2>
                <p class="text-slate-500 mt-1 text-sm font-medium">Visão geral do sistema administrativo e contatos recebidos.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.portal.settings') }}" class="px-4 py-2.5 bg-[#1c2434] hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition-all flex items-center gap-2 uppercase tracking-wider font-sans shadow-xs">
                    <i class="fas fa-palette"></i>
                    Configurar Tema do Portal
                </a>
                <button onclick="window.location.reload()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-xs transition-all flex items-center gap-2 uppercase tracking-wider cursor-pointer font-sans">
                    <i class="fas fa-sync-alt"></i>
                    Atualizar
                </button>
            </div>
        </div>

        <!-- 4 Cartões de Estatísticas (Stats Cards - Bento Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total de Leads -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-5 md:p-6 transition-all hover:shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-envelope-open-text text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Total de Leads</p>
                        <h4 class="text-3xl font-bold text-slate-900 font-mono tracking-tight mt-0.5">{{ number_format($totalLeads) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Card 2: Últimos 7 Dias -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-5 md:p-6 transition-all hover:shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Últimos 7 Dias</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <h4 class="text-3xl font-bold text-slate-900 font-mono tracking-tight">{{ number_format($newLeads) }}</h4>
                            <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded border border-emerald-200 font-mono">✓ Novos</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Atendimento -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-5 md:p-6 transition-all hover:shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0">
                        <i class="fas fa-headset text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Atendimento</p>
                        <h4 class="text-3xl font-bold text-slate-900 font-mono tracking-tight mt-0.5">{{ number_format($totalUsers) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Card 4: Logs / Auditoria -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-5 md:p-6 transition-all hover:shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                        <i class="fas fa-shield-alt text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Auditoria</p>
                        <h4 class="text-3xl font-bold text-slate-900 font-mono tracking-tight mt-0.5">{{ number_format($totalAuditLogs) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seção do Gráfico -->
        <div class="bg-white p-5 md:p-6 rounded-xl border border-slate-200 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 tracking-tight mb-4">Evolução Mensal (Mensagens de Leads & Usuários)</h3>
            <div class="relative h-[280px] w-full">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Tabelas de Dados de Alta Densidade -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Últimos Leads Recebidos -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden flex flex-col h-full">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-base font-bold text-slate-900">Leads & Mensagens Recentes</h3>
                    <a href="{{ route('admin.leads.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors uppercase tracking-wider font-sans">
                        Ver Todos <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Remetente</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Status</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentLeads as $lead)
                                <tr class="hover:bg-slate-50/60 transition-colors border-b border-slate-100">
                                    <td class="px-6 py-3.5">
                                        <div class="font-bold text-slate-900 text-sm font-sans">{{ $lead->name }}</div>
                                        <div class="text-xs text-slate-500 font-sans">{{ $lead->email }}</div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        @if(isset($lead->read_at) && $lead->read_at)
                                            <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded border border-emerald-200 font-mono">✓ LIDO</span>
                                        @else
                                            <span class="text-[10px] bg-amber-50 text-amber-700 font-bold px-2 py-0.5 rounded border border-amber-200 font-mono">⚡ NOVO</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <a href="{{ route('admin.leads.show', $lead) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-all shadow-xs inline-block font-sans">
                                            Ver
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-xs text-slate-400 uppercase tracking-widest font-mono">Nenhuma mensagem recebida ainda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Últimas Atividades / Logs -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden flex flex-col h-full">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-base font-bold text-slate-900">Atividades Recentes no Painel</h3>
                    <a href="{{ route('admin.logs.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors uppercase tracking-wider font-sans">
                        Ver Logs <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Usuário</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Ação</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentLogs as $log)
                                <tr class="hover:bg-slate-50/60 transition-colors border-b border-slate-100">
                                    <td class="px-6 py-3.5">
                                        <div class="font-bold text-slate-900 text-xs font-sans">{{ $log->user->name ?? 'Sistema' }}</div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <span class="text-xs text-slate-700 truncate max-w-[200px] block font-sans" title="{{ $log->formatted_description }}">{{ $log->formatted_description }}</span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-xs text-slate-500 font-mono">
                                        {{ $log->created_at->format('d/m H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-xs text-slate-400 uppercase tracking-widest font-mono">Nenhum log registrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Inicialização do Gráfico -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initDashboardChart();
        });

        function initDashboardChart() {
            const ctx = document.getElementById('monthlyChart');
            if(!ctx) return;
            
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
                            label: 'Leads / Mensagens',
                            data: chartData.leads,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                        },
                        {
                            label: 'Usuários Cadastrados',
                            data: chartData.users,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { font: { family: "'Inter', sans-serif", weight: '600' }, color: '#0f172a' }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { family: "'JetBrains Mono', monospace", size: 11 } } },
                        y: { grid: { borderDash: [4, 4], color: '#e2e8f0' }, ticks: { color: '#64748b', precision: 0, font: { family: "'JetBrains Mono', monospace", size: 11 } } }
                    }
                }
            });
        }
    </script>
</x-app-layout>
