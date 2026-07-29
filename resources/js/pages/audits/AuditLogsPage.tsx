import React, { useState } from 'react';
import { ColumnDef } from '@tanstack/react-table';
import { DataTable } from '@/components/ui/DataTable';
import { Badge } from '@/components/ui/Badge';
import { AuditLog } from '@/types';
import { History, User, Activity, Globe } from 'lucide-react';

const mockLogs: AuditLog[] = [
  { id: 1, user_name: 'Administrador Principal', event: 'created', auditable_type: 'App\\Models\\User', ip_address: '127.0.0.1', created_at: '2026-07-29 14:32:10' },
  { id: 2, user_name: 'João Operador', event: 'updated', auditable_type: 'App\\Models\\Lead', ip_address: '192.168.1.15', created_at: '2026-07-29 13:15:00' },
  { id: 3, user_name: 'Administrador Principal', event: 'updated', auditable_type: 'App\\Models\\Role', ip_address: '127.0.0.1', created_at: '2026-07-29 11:05:44' },
  { id: 4, user_name: 'Clara Gerente', event: 'deleted', auditable_type: 'App\\Models\\MenuItem', ip_address: '189.10.45.2', created_at: '2026-07-28 18:40:12' },
];

export const AuditLogsPage: React.FC = () => {
  const [logs] = useState<AuditLog[]>(mockLogs);

  const columns: ColumnDef<AuditLog>[] = [
    {
      accessorKey: 'user_name',
      header: 'Usuário',
      cell: ({ row }) => (
        <div className="flex items-center gap-2 font-semibold text-slate-800 dark:text-slate-200">
          <User className="w-3.5 h-3.5 text-accent" />
          {row.original.user_name}
        </div>
      ),
    },
    {
      accessorKey: 'event',
      header: 'Evento',
      cell: ({ row }) => {
        const ev = row.original.event;
        const variant = ev === 'created' ? 'success' : ev === 'updated' ? 'warning' : 'danger';
        return <Badge variant={variant}>{ev.toUpperCase()}</Badge>;
      },
    },
    {
      accessorKey: 'auditable_type',
      header: 'Entidade / Modelo',
      cell: ({ row }) => (
        <span className="font-mono text-xs text-slate-600 dark:text-slate-400 flex items-center gap-1.5">
          <Activity className="w-3.5 h-3.5 text-slate-400" />
          {row.original.auditable_type.split('\\').pop()}
        </span>
      ),
    },
    {
      accessorKey: 'ip_address',
      header: 'Endereço IP',
      cell: ({ row }) => (
        <span className="text-xs text-slate-500 flex items-center gap-1">
          <Globe className="w-3 h-3 text-slate-400" />
          {row.original.ip_address}
        </span>
      ),
    },
    {
      accessorKey: 'created_at',
      header: 'Data / Hora',
      cell: ({ row }) => <span className="text-xs text-slate-500 font-mono">{row.original.created_at}</span>,
    },
  ];

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <History className="w-7 h-7 text-accent" />
            Trilha de Auditoria (Audit Logs)
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Histórico completo de alterações, criações e exclusões no sistema.
          </p>
        </div>
      </div>

      <DataTable columns={columns} data={logs} searchPlaceholder="Buscar por usuário ou entidade..." />
    </div>
  );
};
