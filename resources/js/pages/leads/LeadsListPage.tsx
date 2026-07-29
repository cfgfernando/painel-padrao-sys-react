import React, { useState } from 'react';
import { ColumnDef } from '@tanstack/react-table';
import { DataTable } from '@/components/ui/DataTable';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { Modal } from '@/components/ui/Modal';
import { Lead } from '@/types';
import { UserCheck, Eye, Edit2, PhoneCall, Mail } from 'lucide-react';
import toast from 'react-hot-toast';

const mockLeads: Lead[] = [
  { id: 1, name: 'Roberto Silva', email: 'roberto@empresa.com', phone: '(41) 99887-1122', status: 'CONVERTIDO', source: 'Google Ads', created_at: '2026-07-28' },
  { id: 2, name: 'Mariana Costa', email: 'mariana@tech.com', phone: '(11) 98765-4321', status: 'EM_ATENDIMENTO', source: 'Instagram', created_at: '2026-07-28' },
  { id: 3, name: 'Carlos Eduardo', email: 'carlos@vendas.com', phone: '(31) 99123-8877', status: 'NOVO', source: 'Formulário Site', created_at: '2026-07-29' },
  { id: 4, name: 'Fernanda Lima', email: 'fernanda@design.io', phone: '(48) 98877-3344', status: 'NOVO', source: 'Indicação', created_at: '2026-07-29' },
  { id: 5, name: 'Lucas Oliveira', email: 'lucas@consultoria.com.br', phone: '(21) 97766-5544', status: 'PERDIDO', source: 'LinkedIn', created_at: '2026-07-25' },
];

export const LeadsListPage: React.FC = () => {
  const [leads, setLeads] = useState<Lead[]>(mockLeads);
  const [selectedLead, setSelectedLead] = useState<Lead | null>(null);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [activeTab, setActiveTab] = useState<string>('TODOS');

  const filteredLeads = activeTab === 'TODOS'
    ? leads
    : leads.filter((l) => l.status === activeTab);

  const handleUpdateStatus = (newStatus: Lead['status']) => {
    if (!selectedLead) return;
    setLeads((prev) =>
      prev.map((l) => (l.id === selectedLead.id ? { ...l, status: newStatus } : l))
    );
    toast.success(`Status do lead alterado para ${newStatus}`);
    setIsModalOpen(false);
  };

  const columns: ColumnDef<Lead>[] = [
    {
      accessorKey: 'name',
      header: 'Nome do Lead',
      cell: ({ row }) => (
        <div>
          <div className="font-semibold text-slate-900 dark:text-slate-100">{row.original.name}</div>
          <div className="text-xs text-slate-400">{row.original.source}</div>
        </div>
      ),
    },
    {
      accessorKey: 'email',
      header: 'Contato',
      cell: ({ row }) => (
        <div className="text-xs space-y-0.5">
          <div className="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
            <Mail className="w-3.5 h-3.5 text-slate-400" />
            {row.original.email}
          </div>
          <div className="flex items-center gap-1.5 text-slate-500">
            <PhoneCall className="w-3.5 h-3.5 text-slate-400" />
            {row.original.phone}
          </div>
        </div>
      ),
    },
    {
      accessorKey: 'status',
      header: 'Status',
      cell: ({ row }) => {
        const status = row.original.status;
        const variants: Record<string, 'success' | 'warning' | 'accent' | 'danger'> = {
          CONVERTIDO: 'success',
          EM_ATENDIMENTO: 'warning',
          NOVO: 'accent',
          PERDIDO: 'danger',
        };
        return <Badge variant={variants[status]}>{status.replace('_', ' ')}</Badge>;
      },
    },
    {
      accessorKey: 'created_at',
      header: 'Data de Cadastro',
      cell: ({ row }) => <span className="text-xs text-slate-500">{row.original.created_at}</span>,
    },
    {
      id: 'actions',
      header: 'Ações',
      cell: ({ row }) => (
        <div className="flex items-center gap-2">
          <Button
            size="sm"
            variant="outline"
            leftIcon={<Edit2 className="w-3.5 h-3.5" />}
            onClick={() => {
              setSelectedLead(row.original);
              setIsModalOpen(true);
            }}
          >
            Editar Status
          </Button>
        </div>
      ),
    },
  ];

  return (
    <div className="space-y-6">
      {/* Cabeçalho */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <UserCheck className="w-7 h-7 text-accent" />
            Gestão de Leads & Oportunidades
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Gerencie novos contatos e acompanhe o pipeline de atendimento.
          </p>
        </div>
      </div>

      {/* Tabs de Filtro de Status */}
      <div className="flex border-b border-slate-200 dark:border-slate-700 space-x-4 overflow-x-auto pb-0.5">
        {['TODOS', 'NOVO', 'EM_ATENDIMENTO', 'CONVERTIDO', 'PERDIDO'].map((tab) => (
          <button
            key={tab}
            onClick={() => setActiveTab(tab)}
            className={`pb-3 text-xs font-semibold border-b-2 transition-colors ${
              activeTab === tab
                ? 'border-accent text-accent font-bold'
                : 'border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
            }`}
          >
            {tab.replace('_', ' ')}
          </button>
        ))}
      </div>

      {/* Tabela de Dados */}
      <DataTable columns={columns} data={filteredLeads} searchPlaceholder="Buscar por nome, e-mail ou telefone..." />

      {/* Modal de Alteração de Status */}
      <Modal isOpen={isModalOpen} onClose={() => setIsModalOpen(false)} title="Atualizar Status do Lead">
        {selectedLead && (
          <div className="space-y-4">
            <div>
              <p className="text-sm font-semibold text-slate-800 dark:text-slate-100">{selectedLead.name}</p>
              <p className="text-xs text-slate-500">{selectedLead.email} &bull; {selectedLead.phone}</p>
            </div>

            <div className="space-y-2">
              <label className="text-xs font-semibold text-slate-700 dark:text-slate-300">Selecione o Novo Status:</label>
              <div className="grid grid-cols-2 gap-2">
                {(['NOVO', 'EM_ATENDIMENTO', 'CONVERTIDO', 'PERDIDO'] as Lead['status'][]).map((status) => (
                  <button
                    key={status}
                    onClick={() => handleUpdateStatus(status)}
                    className={`p-3 rounded-lg border text-xs font-semibold transition-all ${
                      selectedLead.status === status
                        ? 'border-accent bg-blue-50 text-accent font-bold dark:bg-blue-950/40'
                        : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50'
                    }`}
                  >
                    {status.replace('_', ' ')}
                  </button>
                ))}
              </div>
            </div>

            <div className="pt-4 flex justify-end gap-2">
              <Button variant="ghost" onClick={() => setIsModalOpen(false)}>
                Cancelar
              </Button>
            </div>
          </div>
        )}
      </Modal>
    </div>
  );
};
