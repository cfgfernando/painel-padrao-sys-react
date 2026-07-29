import React, { useState } from 'react';
import { Card } from '@/components/ui/Card';
import { Button } from '@/components/ui/Button';
import { Badge } from '@/components/ui/Badge';
import { DataTable } from '@/components/ui/DataTable';
import { Modal } from '@/components/ui/Modal';
import { ColumnDef } from '@tanstack/react-table';
import { KeyRound, Plus, Edit2, Trash2, ShieldCheck, Layers, Lock } from 'lucide-react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import toast from 'react-hot-toast';

export interface PermissionItem {
  id: number;
  name: string;
  label: string;
  category: string;
  guard_name: string;
  roles_count: number;
  created_at: string;
}

const mockPermissions: PermissionItem[] = [
  { id: 1, name: 'users.manage', label: 'Gerenciar Usuários (Criar, Editar, Deletar)', category: 'Usuários', guard_name: 'web', roles_count: 2, created_at: '2026-07-29' },
  { id: 2, name: 'roles.manage', label: 'Gerenciar Perfis & Permissões', category: 'Segurança', guard_name: 'web', roles_count: 2, created_at: '2026-07-29' },
  { id: 3, name: 'leads.manage', label: 'Gestão Completa de Leads e Mensagens', category: 'Operacional', guard_name: 'web', roles_count: 3, created_at: '2026-07-29' },
  { id: 4, name: 'settings.manage', label: 'Configurações Globais do Sistema', category: 'Sistema', guard_name: 'web', roles_count: 1, created_at: '2026-07-29' },
  { id: 5, name: 'audits.view', label: 'Visualizar Trilha de Auditoria', category: 'Segurança', guard_name: 'web', roles_count: 1, created_at: '2026-07-29' },
  { id: 6, name: 'reports.view', label: 'Acessar Relatórios Gerenciais', category: 'Relatórios', guard_name: 'web', roles_count: 2, created_at: '2026-07-29' },
  { id: 7, name: 'menus.manage', label: 'Gestão da Estrutura de Menus e Sidebar', category: 'Sistema', guard_name: 'web', roles_count: 1, created_at: '2026-07-29' },
  { id: 8, name: 'portal.manage', label: 'Gerenciar Conteúdo do Portal e Landing Page', category: 'Portal', guard_name: 'web', roles_count: 1, created_at: '2026-07-29' },
];

const permissionSchema = z.object({
  name: z.string().min(3, 'O nome técnico deve ter pelo menos 3 caracteres'),
  label: z.string().min(3, 'A descrição deve ter pelo menos 3 caracteres'),
  category: z.string().min(2, 'Selecione ou digite uma categoria'),
});

type PermissionFormData = z.infer<typeof permissionSchema>;

export const PermissionsListPage: React.FC = () => {
  const [permissions, setPermissions] = useState<PermissionItem[]>(mockPermissions);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [editingPermission, setEditingPermission] = useState<PermissionItem | null>(null);

  const {
    register,
    handleSubmit,
    reset,
    setValue,
    formState: { errors, isSubmitting },
  } = useForm<PermissionFormData>({
    resolver: zodResolver(permissionSchema),
  });

  const handleOpenCreateModal = () => {
    setEditingPermission(null);
    reset({ name: '', label: '', category: 'Segurança' });
    setIsModalOpen(true);
  };

  const handleOpenEditModal = (permission: PermissionItem) => {
    setEditingPermission(permission);
    setValue('name', permission.name);
    setValue('label', permission.label);
    setValue('category', permission.category);
    setIsModalOpen(true);
  };

  const handleDeletePermission = (permission: PermissionItem) => {
    if (confirm(`Tem certeza que deseja excluir a permissão "${permission.name}"?`)) {
      setPermissions((prev) => prev.filter((p) => p.id !== permission.id));
      toast.success(`Permissão "${permission.name}" removida com sucesso!`);
    }
  };

  const onSubmit = (data: PermissionFormData) => {
    if (editingPermission) {
      setPermissions((prev) =>
        prev.map((p) => (p.id === editingPermission.id ? { ...p, ...data } : p))
      );
      toast.success(`Permissão "${data.name}" atualizada com sucesso!`);
    } else {
      const newPermission: PermissionItem = {
        id: Date.now(),
        name: data.name,
        label: data.label,
        category: data.category,
        guard_name: 'web',
        roles_count: 0,
        created_at: new Date().toISOString().split('T')[0],
      };
      setPermissions((prev) => [newPermission, ...prev]);
      toast.success(`Permissão "${data.name}" criada com sucesso!`);
    }
    setIsModalOpen(false);
  };

  const columns: ColumnDef<PermissionItem>[] = [
    {
      accessorKey: 'name',
      header: 'Permissão (Chave Técnica)',
      cell: ({ row }) => (
        <div className="flex items-center gap-2">
          <KeyRound className="w-4 h-4 text-accent" />
          <code className="text-xs font-mono font-semibold bg-slate-100 dark:bg-slate-700/60 text-slate-800 dark:text-slate-200 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-600">
            {row.original.name}
          </code>
        </div>
      ),
    },
    {
      accessorKey: 'label',
      header: 'Descrição / Rótulo',
      cell: ({ row }) => (
        <span className="text-xs font-medium text-slate-700 dark:text-slate-300">
          {row.original.label}
        </span>
      ),
    },
    {
      accessorKey: 'category',
      header: 'Categoria',
      cell: ({ row }) => (
        <Badge variant="neutral">
          {row.original.category}
        </Badge>
      ),
    },
    {
      accessorKey: 'roles_count',
      header: 'Perfis Associados',
      cell: ({ row }) => (
        <Badge variant={row.original.roles_count > 0 ? 'success' : 'neutral'}>
          {row.original.roles_count} {row.original.roles_count === 1 ? 'perfil' : 'perfis'}
        </Badge>
      ),
    },
    {
      accessorKey: 'guard_name',
      header: 'Guard',
      cell: ({ row }) => (
        <span className="text-xs text-slate-500 font-mono">
          {row.original.guard_name}
        </span>
      ),
    },
    {
      id: 'actions',
      header: () => <div className="text-right">Ações</div>,
      cell: ({ row }) => (
        <div className="flex items-center justify-end gap-1">
          <button
            onClick={() => handleOpenEditModal(row.original)}
            className="p-1.5 rounded-lg text-slate-500 hover:text-accent hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
            title="Editar Permissão"
          >
            <Edit2 className="w-4 h-4" />
          </button>
          <button
            onClick={() => handleDeletePermission(row.original)}
            className="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
            title="Excluir Permissão"
          >
            <Trash2 className="w-4 h-4" />
          </button>
        </div>
      ),
    },
  ];

  return (
    <div className="space-y-6">
      {/* Header da Página */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <KeyRound className="w-7 h-7 text-accent" />
            Gestão de Permissões do Sistema
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Cadastre e organize as permissões granulares aplicáveis aos perfis de acesso.
          </p>
        </div>
        <Button variant="accent" leftIcon={<Plus className="w-4 h-4" />} onClick={handleOpenCreateModal}>
          Nova Permissão
        </Button>
      </div>

      {/* Cards de Métricas */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center">
            <KeyRound className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{permissions.length}</div>
            <div className="text-xs text-slate-500">Total de Permissões</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center">
            <Layers className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">
              {new Set(permissions.map((p) => p.category)).size}
            </div>
            <div className="text-xs text-slate-500">Categorias / Módulos</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 flex items-center justify-center">
            <ShieldCheck className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">
              {permissions.filter((p) => p.roles_count > 0).length}
            </div>
            <div className="text-xs text-slate-500">Permissões em Uso</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/30 text-amber-600 flex items-center justify-center">
            <Lock className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">web</div>
            <div className="text-xs text-slate-500">Guard Padrão</div>
          </div>
        </Card>
      </div>

      {/* Tabela Principal */}
      <DataTable
        columns={columns}
        data={permissions}
        searchPlaceholder="Buscar por permissão ou categoria..."
      />

      {/* Modal Criar/Editar */}
      <Modal
        isOpen={isModalOpen}
        onClose={() => setIsModalOpen(false)}
        title={editingPermission ? 'Editar Permissão' : 'Nova Permissão'}
      >
        <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Nome Técnico (Identificador único)
            </label>
            <input
              type="text"
              {...register('name')}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent font-mono text-slate-900 dark:text-slate-100"
              placeholder="ex: reports.export"
            />
            {errors.name && <p className="text-xs text-rose-500 mt-1">{errors.name.message}</p>}
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Descrição Legível / Rótulo
            </label>
            <input
              type="text"
              {...register('label')}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              placeholder="ex: Exportar Relatórios Executivos em PDF"
            />
            {errors.label && <p className="text-xs text-rose-500 mt-1">{errors.label.message}</p>}
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Categoria / Módulo
            </label>
            <select
              {...register('category')}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
            >
              <option value="Usuários">Usuários</option>
              <option value="Segurança">Segurança</option>
              <option value="Operacional">Operacional</option>
              <option value="Sistema">Sistema</option>
              <option value="Relatórios">Relatórios</option>
              <option value="Portal">Portal</option>
            </select>
            {errors.category && <p className="text-xs text-rose-500 mt-1">{errors.category.message}</p>}
          </div>

          <div className="flex justify-end gap-2 pt-4 border-t border-slate-100 dark:border-slate-700">
            <Button variant="secondary" type="button" onClick={() => setIsModalOpen(false)}>
              Cancelar
            </Button>
            <Button variant="accent" type="submit" isLoading={isSubmitting}>
              {editingPermission ? 'Salvar Alterações' : 'Criar Permissão'}
            </Button>
          </div>
        </form>
      </Modal>
    </div>
  );
};
