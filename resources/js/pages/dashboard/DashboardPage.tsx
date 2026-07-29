import React from 'react';
import { Card } from '@/components/ui/Card';
import { Badge } from '@/components/ui/Badge';
import {
  Users,
  UserCheck,
  TrendingUp,
  Clock,
  ArrowUpRight,
  ArrowDownRight,
} from 'lucide-react';
import {
  AreaChart,
  Area,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  ResponsiveContainer,
  PieChart,
  Pie,
  Cell,
} from 'recharts';

const monthlyData = [
  { month: 'Jan', leads: 400, converted: 240 },
  { month: 'Fev', leads: 500, converted: 310 },
  { month: 'Mar', leads: 600, converted: 420 },
  { month: 'Abr', leads: 780, converted: 530 },
  { month: 'Mai', leads: 900, converted: 670 },
  { month: 'Jun', leads: 1100, converted: 850 },
];

const sourceData = [
  { name: 'Google Ads', value: 45, color: '#2563eb' },
  { name: 'Redes Sociais', value: 30, color: '#10b981' },
  { name: 'Indicação', value: 15, color: '#f59e0b' },
  { name: 'Orgânico', value: 10, color: '#8b5cf6' },
];

const recentLeads = [
  { id: 1, name: 'Roberto Silva', email: 'roberto@empresa.com', phone: '(41) 99887-1122', status: 'CONVERTIDO', date: 'Há 10 min' },
  { id: 2, name: 'Mariana Costa', email: 'mariana@tech.com', phone: '(11) 98765-4321', status: 'EM_ATENDIMENTO', date: 'Há 45 min' },
  { id: 3, name: 'Carlos Eduardo', email: 'carlos@vendas.com', phone: '(31) 99123-8877', status: 'NOVO', date: 'Há 2 horas' },
  { id: 4, name: 'Fernanda Lima', email: 'fernanda@design.io', phone: '(48) 98877-3344', status: 'NOVO', date: 'Há 3 horas' },
];

export const DashboardPage: React.FC = () => {
  return (
    <div className="space-y-6">
      {/* Cabeçalho da Página */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100">Visão Geral & Dashboard</h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Acompanhe em tempo real o desempenho de leads, conversões e atendimentos.
          </p>
        </div>
        <div className="flex items-center gap-2">
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
            <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Sistema Operacional
          </span>
        </div>
      </div>

      {/* 4 Cards de Estatísticas */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {/* Card 1 */}
        <Card className="p-5">
          <div className="flex items-center justify-between">
            <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400 flex items-center justify-center">
              <Users className="w-6 h-6" />
            </div>
            <span className="flex items-center text-xs font-semibold text-emerald-600">
              <ArrowUpRight className="w-4 h-4" /> +14%
            </span>
          </div>
          <div className="mt-4">
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">1,280</div>
            <div className="text-xs font-medium text-slate-500 mt-1">Total de Leads</div>
          </div>
        </Card>

        {/* Card 2 */}
        <Card className="p-5">
          <div className="flex items-center justify-between">
            <div className="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400 flex items-center justify-center">
              <UserCheck className="w-6 h-6" />
            </div>
            <span className="flex items-center text-xs font-semibold text-emerald-600">
              <ArrowUpRight className="w-4 h-4" /> +22%
            </span>
          </div>
          <div className="mt-4">
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">850</div>
            <div className="text-xs font-medium text-slate-500 mt-1">Leads Convertidos</div>
          </div>
        </Card>

        {/* Card 3 */}
        <Card className="p-5">
          <div className="flex items-center justify-between">
            <div className="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400 flex items-center justify-center">
              <Clock className="w-6 h-6" />
            </div>
            <span className="flex items-center text-xs font-semibold text-rose-600">
              <ArrowDownRight className="w-4 h-4" /> -3%
            </span>
          </div>
          <div className="mt-4">
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">142</div>
            <div className="text-xs font-medium text-slate-500 mt-1">Em Atendimento</div>
          </div>
        </Card>

        {/* Card 4 */}
        <Card className="p-5">
          <div className="flex items-center justify-between">
            <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400 flex items-center justify-center">
              <TrendingUp className="w-6 h-6" />
            </div>
            <span className="flex items-center text-xs font-semibold text-emerald-600">
              <ArrowUpRight className="w-4 h-4" /> +8.5%
            </span>
          </div>
          <div className="mt-4">
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">66.4%</div>
            <div className="text-xs font-medium text-slate-500 mt-1">Taxa de Conversão</div>
          </div>
        </Card>
      </div>

      {/* Seção de Gráficos Recharts */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Gráfico de Evolução de Leads (2 Colunas) */}
        <Card
          title="Evolução de Leads e Conversões"
          subtitle="Desempenho comparativo dos últimos 6 meses"
          className="lg:col-span-2"
        >
          <div className="h-72 w-full pt-4">
            <ResponsiveContainer width="100%" height="100%">
              <AreaChart data={monthlyData} margin={{ top: 10, right: 30, left: 0, bottom: 0 }}>
                <defs>
                  <linearGradient id="colorLeads" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="5%" stopColor="#2563eb" stopOpacity={0.4} />
                    <stop offset="95%" stopColor="#2563eb" stopOpacity={0} />
                  </linearGradient>
                  <linearGradient id="colorConverted" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="5%" stopColor="#10b981" stopOpacity={0.4} />
                    <stop offset="95%" stopColor="#10b981" stopOpacity={0} />
                  </linearGradient>
                </defs>
                <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#e2e8f0" />
                <XAxis dataKey="month" stroke="#94a3b8" fontSize={12} tickLine={false} />
                <YAxis stroke="#94a3b8" fontSize={12} tickLine={false} />
                <Tooltip
                  contentStyle={{
                    backgroundColor: '#0f172a',
                    borderColor: '#1e293b',
                    borderRadius: '8px',
                    color: '#fff',
                    fontSize: '12px',
                  }}
                />
                <Area type="monotone" dataKey="leads" name="Total Leads" stroke="#2563eb" strokeWidth={2.5} fillOpacity={1} fill="url(#colorLeads)" />
                <Area type="monotone" dataKey="converted" name="Convertidos" stroke="#10b981" strokeWidth={2.5} fillOpacity={1} fill="url(#colorConverted)" />
              </AreaChart>
            </ResponsiveContainer>
          </div>
        </Card>

        {/* Gráfico de Rosca por Origem (1 Coluna) */}
        <Card title="Origem dos Leads" subtitle="Distribuição por canal de captação">
          <div className="h-56 w-full flex items-center justify-center">
            <ResponsiveContainer width="100%" height="100%">
              <PieChart>
                <Pie data={sourceData} innerRadius={55} outerRadius={80} paddingAngle={4} dataKey="value">
                  {sourceData.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.color} />
                  ))}
                </Pie>
                <Tooltip />
              </PieChart>
            </ResponsiveContainer>
          </div>
          <div className="grid grid-cols-2 gap-2 mt-2 pt-4 border-t border-slate-100 dark:border-slate-700">
            {sourceData.map((item) => (
              <div key={item.name} className="flex items-center gap-2 text-xs">
                <span className="w-2.5 h-2.5 rounded-full shrink-0" style={{ backgroundColor: item.color }} />
                <span className="text-slate-600 dark:text-slate-400 truncate">{item.name}</span>
                <span className="font-semibold text-slate-900 dark:text-slate-200 ml-auto">{item.value}%</span>
              </div>
            ))}
          </div>
        </Card>
      </div>

      {/* Tabela de Leads Recentes */}
      <Card title="Leads Recentes" subtitle="Últimas solicitações registradas no portal">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead>
              <tr className="bg-slate-50 dark:bg-slate-800/80 text-slate-500 border-b border-slate-100 dark:border-slate-700 uppercase text-[11px] font-semibold">
                <th className="px-4 py-3">Nome</th>
                <th className="px-4 py-3">Contato</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3 text-right">Data</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 dark:divide-slate-700/50">
              {recentLeads.map((lead) => (
                <tr key={lead.id} className="hover:bg-slate-50/60 dark:hover:bg-slate-700/30">
                  <td className="px-4 py-3 font-semibold text-slate-900 dark:text-slate-100">{lead.name}</td>
                  <td className="px-4 py-3 text-xs text-slate-500">
                    <div>{lead.email}</div>
                    <div className="text-slate-400">{lead.phone}</div>
                  </td>
                  <td className="px-4 py-3">
                    <Badge
                      variant={
                        lead.status === 'CONVERTIDO'
                          ? 'success'
                          : lead.status === 'EM_ATENDIMENTO'
                          ? 'warning'
                          : 'accent'
                      }
                    >
                      {lead.status.replace('_', ' ')}
                    </Badge>
                  </td>
                  <td className="px-4 py-3 text-right text-xs text-slate-400">{lead.date}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  );
};
