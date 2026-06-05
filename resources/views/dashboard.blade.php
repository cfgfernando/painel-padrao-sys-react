<x-app-layout>
    @section('title', 'Dashboard Inicial')

    <div class="space-y-8 animate-reveal-up">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard</h2>
                <p class="text-slate-500 mt-1 font-medium">Visão geral da estrutura base do sistema e atividades recentes.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.location.reload()" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    Sincronizar
                </button>
            </div>
        </div>

        <!-- 4 Cartões de Resumo (Bento Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total de Usuários -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs transition-all hover:shadow-md hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Total de Usuários</p>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">groups</span>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalUsers) }}</span>
                    <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded border border-emerald-200 font-mono uppercase">Ativos</span>
                </div>
            </div>

            <!-- Card 2: Perfis de Acesso -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs transition-all hover:shadow-md hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Perfis de Acesso</p>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalRoles) }}</span>
                </div>
            </div>

            <!-- Card 3: Permissões do Sistema -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs transition-all hover:shadow-md hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Permissões de Sistema</p>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">key</span>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalPermissions) }}</span>
                </div>
            </div>

            <!-- Card 4: Registros de Auditoria -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs transition-all hover:shadow-md hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Trilhas de Auditoria</p>
                    <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 border border-slate-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">history</span>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalLogs) }}</span>
                    <span class="text-[10px] bg-amber-50 text-amber-700 font-bold px-2 py-0.5 rounded border border-amber-200 font-mono uppercase">Sistema Todo</span>
                </div>
            </div>
        </div>

        <!-- Tabelas Recentes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
            <!-- Usuários Recentes -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden transition-all hover:shadow-md duration-300">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Novos Cadastros</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest font-mono flex items-center gap-1">
                        Ver Todos
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Usuário</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Acesso</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentUsers as $user)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 border border-blue-200/50 flex items-center justify-center font-bold text-[10px] font-mono shrink-0">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                                <p class="text-[10px] text-slate-500 truncate mt-0.5">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        @foreach($user->roles as $role)
                                            <span class="text-[9px] bg-slate-100 text-slate-600 font-bold px-2 py-0.5 rounded-full border border-slate-200 font-mono uppercase">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-[11px] font-mono font-medium text-slate-500">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-[11px] text-slate-400 font-mono uppercase tracking-widest">Nenhum registro.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Logs Recentes -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden transition-all hover:shadow-md duration-300">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Últimos Logs do Sistema</h3>
                    <a href="{{ route('admin.logs.index') }}" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest font-mono flex items-center gap-1">
                        Auditoria
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Evento</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Agente</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Quando</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentLogs as $log)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-3.5">
                                        <p class="text-xs font-bold text-slate-800">{{ $log->action }}</p>
                                        <p class="text-[10px] text-slate-500 truncate max-w-[150px] mt-0.5">{{ $log->details }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs font-medium text-slate-600">
                                        {{ $log->user->name ?? 'Sistema' }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-[11px] font-mono font-bold text-slate-500">
                                        {{ $log->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-[11px] text-slate-400 font-mono uppercase tracking-widest">Sem logs.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
