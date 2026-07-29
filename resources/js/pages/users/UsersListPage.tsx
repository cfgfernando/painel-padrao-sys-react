import React, { useState, useMemo } from 'react';
import { ColumnDef } from '@tanstack/react-table';
import { DataTable } from '@/components/ui/DataTable';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { Card } from '@/components/ui/Card';
import { Modal } from '@/components/ui/Modal';
import {
  Plus,
  Users,
  UserCheck,
  UserX,
  Shield,
  Trash2,
  Edit,
  Eye,
  Key,
  Phone,
  Building,
  Mail,
  CheckCircle2,
  XCircle,
  Filter,
  RefreshCw,
} from 'lucide-react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import toast from 'react-hot-toast';

export interface UserItem {
  id: number;
  name: string;
  email: string;
  phone?: string;
  department?: string;
  role: string;
  status: 'active' | 'inactive';
  last_login_at?: string;
  created_at: string;
}

const mockUsers: UserItem[] = [
  {
    id: 1,
    name: 'Administrador Principal',
    email: 'admin@admin.com',
    phone: '(41) 99988-7766',
    department: 'Tecnologia & Sistemas',
    role: 'Administrador',
    status: 'active',
    last_login_at: 'Hoje às 18:25',
    created_at: '2026-05-08',
  },
  {
    id: 2,
    name: 'João Carlos Silva',
    email: 'joao@empresa.com',
    phone: '(41) 98877-6655',
    department: 'Atendimento & Operações',
    role: 'Operador',
    status: 'active',
    last_login_at: 'Hoje às 14:10',
    created_at: '2026-06-12',
  },
  {
    id: 3,
    name: 'Clara Mendes',
    email: 'clara@empresa.com',
    phone: '(11) 97766-5544',
    department: 'Gestão de Vendas',
    role: 'Gerente',
    status: 'inactive',
    last_login_at: 'Há 3 dias',
    created_at: '2026-07-01',
  },
  {
    id: 4,
    name: 'Roberto Souza',
    email: 'roberto@empresa.com',
    phone: '(31) 96655-4433',
    department: 'Financeiro',
    role: 'Gerente',
    status: 'active',
    last_login_at: 'Ontem às 16:45',
    created_at: '2026-07-15',
  },
  {
    id: 5,
    name: 'Mariana Lima',
    email: 'mariana@empresa.com',
    phone: '(21) 95544-3322',
    department: 'Atendimento & Operações',
    role: 'Operador',
    status: 'active',
    last_login_at: 'Hoje às 11:30',
    created_at: '2026-07-20',
  },
];

const userSchema = z.object({
  name: z.string().min(3, 'O nome deve ter pelo menos 3 caracteres'),
  email: z.string().email('E-mail inválido'),
  phone: z.string().optional(),
  department: z.string().min(2, 'Informe o departamento ou setor'),
  role: z.string().min(1, 'Selecione um perfil de acesso'),
  status: z.enum(['active', 'inactive']),
  password: z.string().optional(),
});

type UserFormData = z.infer<typeof userSchema>;

export const UsersListPage: React.FC = () => {
  const [users, setUsers] = useState<UserItem[]>(mockUsers);
  const [statusFilter, setStatusFilter] = useState<string>('all');
  const [roleFilter, setRoleFilter] = useState<string>('all');
  
  // Modais
  const [isFormModalOpen, setIsFormModalOpen] = useState(false);
  const [isViewModalOpen, setIsViewModalOpen] = useState(false);
  const [editingUser, setEditingUser] = useState<UserItem | null>(null);
  const [viewingUser, setViewingUser] = useState<UserItem | null>(null);

  const {
    register,
    handleSubmit,
    reset,
    setValue,
    formState: { errors, isSubmitting },
  } = useForm<UserFormData>({
    resolver: zodResolver(userSchema),
    defaultValues: { status: 'active', role: 'Operador', department: 'Operações' },
  });

  // Estatísticas Rápidas (KPIs)
  const stats = useMemo(() => {
    const total = users.length;
    const active = users.filter((u) => u.status === 'active').length;
    const inactive = users.filter((u) => u.status === 'inactive').length;
    const admins = users.filter((u) => u.role === 'Administrador' || u.role === 'Admin').length;
    return { total, active, inactive, admins };
  }, [users]);

  // Lista Filtrada por Status e Role
  const filteredUsers = useMemo(() => {
    return users.filter((u) => {
      const matchStatus = statusFilter === 'all' || u.status === statusFilter;
      const matchRole = roleFilter === 'all' || u.role === roleFilter;
      return matchStatus && matchRole;
    });
  }, [users, statusFilter, roleFilter]);

  const handleOpenCreateModal = () => {
    setEditingUser(null);
    reset({
      name: '',
      email: '',
      phone: '',
      department: 'Operações',
      role: 'Operador',
      status: 'active',
      password: '',
    });
    setIsFormModalOpen(true);
  };

  const handleOpenEditModal = (user: UserItem) => {
    setEditingUser(user);
    setValue('name', user.name);
    setValue('email', user.email);
    setValue('phone', user.phone || '');
    setValue('department', user.department || 'Geral');
    setValue('role', user.role || 'Operador');
    setValue('status', user.status);
    setIsFormModalOpen(true);
  };

  const handleOpenViewModal = (user: UserItem) => {
    setViewingUser(user);
    setIsViewModalOpen(true);
  };

  const handleToggleStatus = (user: UserItem) => {
    const newStatus = user.status === 'active' ? 'inactive' : 'active';
    setUsers((prev) =>
      prev.map((u) => (u.id === user.id ? { ...u, status: newStatus } : u))
    );
    toast.success(
      `Status do usuário "${user.name}" alterado para ${
        newStatus === 'active' ? 'ATIVO' : 'INATIVO'
      }.`
    );
  };

  const handleResetPassword = (user: UserItem) => {
    toast.success(`E-mail de redefinição de senha enviado para ${user.email}!`);
  };

  const handleDeleteUser = (user: UserItem) => {
    if (confirm(`Tem certeza que deseja excluir o usuário "${user.name}"?`)) {
      setUsers((prev) => prev.filter((u) => u.id !== user.id));
      toast.success(`Usuário "${user.name}" removido com sucesso.`);
    }
  };

  const onSubmit = (data: UserFormData) => {
    if (editingUser) {
      setUsers((prev) =>
        prev.map((u) => (u.id === editingUser.id ? { ...u, ...data } : u))
      );
      toast.success(`Usuário "${data.name}" atualizado com sucesso!`);
    } else {
      const newUser: UserItem = {
        id: Date.now(),
        name: data.name,
        email: data.email,
        phone: data.phone,
        department: data.department,
        role: data.role,
        status: data.status,
        last_login_at: 'Nunca',
        created_at: new Date().toISOString().split('T')[0],
      };
      setUsers((prev) => [newUser, ...prev]);
      toast.success(`Usuário "${data.name}" cadastrado com sucesso!`);
    }
    setIsFormModalOpen(false);
  };

  const columns: ColumnDef<UserItem>[] = [
    {
      accessorKey: 'name',
      header: 'Usuário',
      cell: ({ row }) => {
        const u = row.original;
        const initials = u.name
          .split(' ')
          .map((n) => n[0])
          .join('')
          .substring(0, 2)
          .toUpperCase();

        return (
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-full bg-accent/15 text-accent font-bold flex items-center justify-center text-xs border border-accent/20">
              {initials}
            </div>
            <div>
              <div
                onClick={() => handleOpenViewModal(u)}
                className="font-semibold text-slate-900 dark:text-slate-100 hover:text-accent cursor-pointer transition-colors"
              >
                {u.name}
              </div>
              <div className="text-xs text-slate-400 flex items-center gap-2">
                <span className="flex items-center gap-1"><Mail className="w-3 h-3" />{u.email}</span>
                {u.phone && <span className="flex items-center gap-1 border-l pl-2 border-slate-200 dark:border-slate-700"><Phone className="w-3 h-3" />{u.phone}</span>}
              </div>
            </div>
          </div>
        );
      },
    },
    {
      accessorKey: 'department',
      header: 'Departamento',
      cell: ({ row }) => (
        <span className="text-xs font-medium text-slate-600 dark:text-slate-300 flex items-center gap-1.5">
          <Building className="w-3.5 h-3.5 text-slate-400" />
          {row.original.department || 'Geral'}
        </span>
      ),
    },
    {
      accessorKey: 'role',
      header: 'Perfil / Role',
      cell: ({ row }) => {
        const role = row.original.role;
        const badgeColor =
          role === 'Administrador' || role === 'Admin'
            ? 'border-purple-200 bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:border-purple-800 dark:text-purple-300'
            : role === 'Gerente'
            ? 'border-blue-200 bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:border-blue-800 dark:text-blue-300'
            : 'border-slate-200 bg-slate-50 text-slate-700 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300';

        return (
          <span className={`inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full border ${badgeColor}`}>
            <Shield className="w-3 h-3" />
            {role}
          </span>
        );
      },
    },
    {
      accessorKey: 'status',
      header: 'Status da Conta',
      cell: ({ row }) => {
        const u = row.original;
        const isActive = u.status === 'active';
        return (
          <button
            onClick={() => handleToggleStatus(u)}
            className="group flex items-center gap-1.5 focus:outline-none"
            title="Clique para alternar o status do usuário"
          >
            <Badge variant={isActive ? 'success' : 'danger'}>
              {isActive ? 'ATIVO' : 'INATIVO'}
            </Badge>
            <RefreshCw className="w-3 h-3 text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity" />
          </button>
        );
      },
    },
    {
      accessorKey: 'last_login_at',
      header: 'Último Acesso',
      cell: ({ row }) => (
        <span className="text-xs text-slate-500 font-medium">
          {row.original.last_login_at || 'Não registrado'}
        </span>
      ),
    },
    {
      id: 'actions',
      header: () => <div className="text-right">Ações</div>,
      cell: ({ row }) => {
        const u = row.original;
        return (
          <div className="flex items-center justify-end gap-1">
            <button
              onClick={() => handleOpenViewModal(u)}
              className="p-1.5 rounded-lg text-slate-500 hover:text-accent hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
              title="Visualizar Perfil"
            >
              <Eye className="w-4 h-4" />
            </button>
            <button
              onClick={() => handleResetPassword(u)}
              className="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/30 transition-colors"
              title="Enviar Redefinição de Senha"
            >
              <Key className="w-4 h-4" />
            </button>
            <button
              onClick={() => handleOpenEditModal(u)}
              className="p-1.5 rounded-lg text-slate-500 hover:text-accent hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
              title="Editar Usuário"
            >
              <Edit className="w-4 h-4" />
            </button>
            <button
              onClick={() => handleDeleteUser(u)}
              className="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
              title="Excluir Usuário"
            >
              <Trash2 className="w-4 h-4" />
            </button>
          </div>
        );
      },
    },
  ];

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <Users className="w-7 h-7 text-accent" />
            Gestão Avançada de Usuários
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Controle completo de contas, cargos, perfis de acesso e auditoria de usuários no sistema.
          </p>
        </div>
        <Button
          variant="accent"
          leftIcon={<Plus className="w-4 h-4" />}
          onClick={handleOpenCreateModal}
        >
          Novo Usuário
        </Button>
      </div>

      {/* Cards de Métricas Rápidas (KPIs) */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center">
            <Users className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.total}</div>
            <div className="text-xs text-slate-500">Total de Usuários</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 flex items-center justify-center">
            <UserCheck className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.active}</div>
            <div className="text-xs text-slate-500">Usuários Ativos</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-rose-100 dark:bg-rose-900/30 text-rose-600 flex items-center justify-center">
            <UserX className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.inactive}</div>
            <div className="text-xs text-slate-500">Usuários Inativos</div>
          </div>
        </Card>

        <Card className="p-4 flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/30 text-purple-600 flex items-center justify-center">
            <Shield className="w-6 h-6" />
          </div>
          <div>
            <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">{stats.admins}</div>
            <div className="text-xs text-slate-500">Administradores</div>
          </div>
        </Card>
      </div>

      {/* Barra de Filtros Rápidos */}
      <div className="flex flex-col sm:flex-row items-center justify-between gap-4 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xs">
        <div className="flex items-center gap-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">
          <Filter className="w-4 h-4 text-accent" />
          Filtros Rápidos:
        </div>

        <div className="flex flex-wrap items-center gap-3 w-full sm:w-auto">
          {/* Filtro por Status */}
          <div className="flex items-center gap-1.5">
            <span className="text-xs font-medium text-slate-600 dark:text-slate-400">Status:</span>
            <select
              value={statusFilter}
              onChange={(e) => setStatusFilter(e.target.value)}
              className="px-2.5 py-1 text-xs bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-800 dark:text-slate-200"
            >
              <option value="all">Todos os Status</option>
              <option value="active">Somente Ativos</option>
              <option value="inactive">Somente Inativos</option>
            </select>
          </div>

          {/* Filtro por Perfil */}
          <div className="flex items-center gap-1.5">
            <span className="text-xs font-medium text-slate-600 dark:text-slate-400">Perfil:</span>
            <select
              value={roleFilter}
              onChange={(e) => setRoleFilter(e.target.value)}
              className="px-2.5 py-1 text-xs bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-800 dark:text-slate-200"
            >
              <option value="all">Todos os Perfis</option>
              <option value="Administrador">Administrador</option>
              <option value="Gerente">Gerente</option>
              <option value="Operador">Operador</option>
            </select>
          </div>

          {(statusFilter !== 'all' || roleFilter !== 'all') && (
            <button
              onClick={() => {
                setStatusFilter('all');
                setRoleFilter('all');
              }}
              className="text-xs text-accent hover:underline font-semibold"
            >
              Limpar Filtros
            </button>
          )}
        </div>
      </div>

      {/* Tabela de Usuários */}
      <DataTable
        columns={columns}
        data={filteredUsers}
        searchPlaceholder="Buscar por nome, e-mail ou telefone..."
      />

      {/* Modal de Cadastro / Edição de Usuário */}
      <Modal
        isOpen={isFormModalOpen}
        onClose={() => setIsFormModalOpen(false)}
        title={editingUser ? 'Editar Usuário' : 'Novo Usuário do Sistema'}
        maxWidth="lg"
      >
        <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Nome Completo
            </label>
            <input
              type="text"
              {...register('name')}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              placeholder="Ex: Carlos Eduardo Silva"
            />
            {errors.name && <p className="text-xs text-rose-500 mt-1">{errors.name.message}</p>}
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                E-mail Corporativo
              </label>
              <input
                type="email"
                {...register('email')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
                placeholder="carlos@empresa.com"
              />
              {errors.email && <p className="text-xs text-rose-500 mt-1">{errors.email.message}</p>}
            </div>

            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                Telefone / WhatsApp
              </label>
              <input
                type="text"
                {...register('phone')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
                placeholder="(41) 99999-8888"
              />
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                Departamento / Setor
              </label>
              <input
                type="text"
                {...register('department')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
                placeholder="Ex: Vendas"
              />
              {errors.department && <p className="text-xs text-rose-500 mt-1">{errors.department.message}</p>}
            </div>

            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                Perfil de Acesso (Role)
              </label>
              <select
                {...register('role')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              >
                <option value="Administrador">Administrador</option>
                <option value="Gerente">Gerente</option>
                <option value="Operador">Operador</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                Status da Conta
              </label>
              <select
                {...register('status')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              >
                <option value="active">ATIVO</option>
                <option value="inactive">INATIVO</option>
              </select>
            </div>
          </div>

          {!editingUser && (
            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                Senha Inicial de Acesso
              </label>
              <input
                type="password"
                {...register('password')}
                className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
                placeholder="••••••••"
              />
            </div>
          )}

          <div className="pt-4 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-700">
            <Button variant="secondary" type="button" onClick={() => setIsFormModalOpen(false)}>
              Cancelar
            </Button>
            <Button variant="accent" type="submit" isLoading={isSubmitting}>
              {editingUser ? 'Salvar Alterações' : 'Cadastrar Usuário'}
            </Button>
          </div>
        </form>
      </Modal>

      {/* Modal Visualização Detalhada do Perfil */}
      <Modal
        isOpen={isViewModalOpen}
        onClose={() => setIsViewModalOpen(false)}
        title="Ficha do Usuário"
      >
        {viewingUser && (
          <div className="space-y-4">
            <div className="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl border border-slate-200 dark:border-slate-700">
              <div className="w-14 h-14 rounded-full bg-accent text-white font-bold flex items-center justify-center text-lg shadow-md">
                {viewingUser.name.substring(0, 2).toUpperCase()}
              </div>
              <div>
                <h3 className="font-bold text-base text-slate-900 dark:text-slate-100">{viewingUser.name}</h3>
                <div className="text-xs text-slate-500">{viewingUser.email}</div>
                <div className="mt-1 flex items-center gap-2">
                  <Badge variant={viewingUser.status === 'active' ? 'success' : 'danger'}>
                    {viewingUser.status === 'active' ? 'CONTA ATIVA' : 'CONTA INATIVA'}
                  </Badge>
                  <span className="text-xs font-semibold text-accent">{viewingUser.role}</span>
                </div>
              </div>
            </div>

            <div className="grid grid-cols-2 gap-4 text-xs">
              <div className="p-3 rounded-lg border border-slate-200 dark:border-slate-700 space-y-1">
                <span className="text-slate-400 font-medium">Departamento</span>
                <div className="font-semibold text-slate-800 dark:text-slate-200">{viewingUser.department || 'Geral'}</div>
              </div>
              <div className="p-3 rounded-lg border border-slate-200 dark:border-slate-700 space-y-1">
                <span className="text-slate-400 font-medium">Telefone</span>
                <div className="font-semibold text-slate-800 dark:text-slate-200">{viewingUser.phone || 'Não informado'}</div>
              </div>
              <div className="p-3 rounded-lg border border-slate-200 dark:border-slate-700 space-y-1">
                <span className="text-slate-400 font-medium">Último Acesso</span>
                <div className="font-semibold text-slate-800 dark:text-slate-200">{viewingUser.last_login_at || 'Nunca'}</div>
              </div>
              <div className="p-3 rounded-lg border border-slate-200 dark:border-slate-700 space-y-1">
                <span className="text-slate-400 font-medium">Data de Cadastro</span>
                <div className="font-semibold text-slate-800 dark:text-slate-200">{viewingUser.created_at}</div>
              </div>
            </div>

            <div className="pt-4 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-700">
              <Button variant="secondary" onClick={() => setIsViewModalOpen(false)}>
                Fechar
              </Button>
              <Button
                variant="accent"
                onClick={() => {
                  setIsViewModalOpen(false);
                  handleOpenEditModal(viewingUser);
                }}
              >
                Editar Cadastro
              </Button>
            </div>
          </div>
        )}
      </Modal>
    </div>
  );
};
