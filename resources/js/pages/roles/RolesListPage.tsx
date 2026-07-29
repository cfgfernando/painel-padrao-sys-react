import React, { useState } from 'react';
import { Card } from '@/components/ui/Card';
import { Button } from '@/components/ui/Button';
import { Badge } from '@/components/ui/Badge';
import { Modal } from '@/components/ui/Modal';
import { Shield, KeyRound, Plus, Check, Edit2, Trash2 } from 'lucide-react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import toast from 'react-hot-toast';

interface RoleItem {
  id: number;
  name: string;
  description: string;
  usersCount: number;
  permissions: string[];
}

const mockRoles: RoleItem[] = [
  {
    id: 1,
    name: 'Administrador',
    description: 'Acesso total a todas as funcionalidades do ERP e configurações avançadas.',
    usersCount: 2,
    permissions: ['users.manage', 'roles.manage', 'leads.manage', 'settings.manage', 'audits.view', 'reports.view'],
  },
  {
    id: 2,
    name: 'Gerente',
    description: 'Gestão de equipes, visualização de relatórios e controle de leads.',
    usersCount: 5,
    permissions: ['leads.manage', 'users.view', 'reports.view'],
  },
  {
    id: 3,
    name: 'Operador',
    description: 'Acesso restrito ao atendimento e alteração de status de leads atribuídos.',
    usersCount: 12,
    permissions: ['leads.manage'],
  },
];

const availablePermissions = [
  { id: 'users.manage', label: 'Gerenciar Usuários (Criar, Editar, Deletar)', category: 'Usuários' },
  { id: 'roles.manage', label: 'Gerenciar Perfis & Permissões', category: 'Segurança' },
  { id: 'leads.manage', label: 'Gestão Completa de Leads', category: 'Operacional' },
  { id: 'settings.manage', label: 'Configurações Globais do Sistema', category: 'Sistema' },
  { id: 'audits.view', label: 'Visualizar Trilha de Auditoria', category: 'Segurança' },
  { id: 'reports.view', label: 'Acessar Relatórios Gerenciais', category: 'Relatórios' },
];

const roleSchema = z.object({
  name: z.string().min(3, 'O nome do perfil deve ter pelo menos 3 caracteres'),
  description: z.string().min(5, 'A descrição deve ter pelo menos 5 caracteres'),
});

type RoleFormData = z.infer<typeof roleSchema>;

export const RolesListPage: React.FC = () => {
  const [roles, setRoles] = useState<RoleItem[]>(mockRoles);
  const [selectedRole, setSelectedRole] = useState<RoleItem>(roles[0]);
  const [activePermissions, setActivePermissions] = useState<string[]>(roles[0].permissions);
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [editingRole, setEditingRole] = useState<RoleItem | null>(null);

  const {
    register,
    handleSubmit,
    reset,
    setValue,
    formState: { errors, isSubmitting },
  } = useForm<RoleFormData>({
    resolver: zodResolver(roleSchema),
  });

  const handleOpenCreateModal = () => {
    setEditingRole(null);
    reset({ name: '', description: '' });
    setIsModalOpen(true);
  };

  const handleOpenEditModal = (e: React.MouseEvent, role: RoleItem) => {
    e.stopPropagation();
    setEditingRole(role);
    setValue('name', role.name);
    setValue('description', role.description);
    setIsModalOpen(true);
  };

  const handleDeleteRole = (e: React.MouseEvent, role: RoleItem) => {
    e.stopPropagation();
    if (roles.length <= 1) {
      toast.error('Não é possível excluir o único perfil existente.');
      return;
    }
    if (confirm(`Tem certeza que deseja excluir o perfil "${role.name}"?`)) {
      const filtered = roles.filter((r) => r.id !== role.id);
      setRoles(filtered);
      if (selectedRole.id === role.id) {
        setSelectedRole(filtered[0]);
        setActivePermissions(filtered[0].permissions);
      }
      toast.success(`Perfil "${role.name}" removido com sucesso.`);
    }
  };

  const handleSelectRole = (role: RoleItem) => {
    setSelectedRole(role);
    setActivePermissions(role.permissions);
  };

  const togglePermission = (permId: string) => {
    const updated = activePermissions.includes(permId)
      ? activePermissions.filter((p) => p !== permId)
      : [...activePermissions, permId];

    setActivePermissions(updated);
    
    // Atualizar no estado de roles
    setRoles((prev) =>
      prev.map((r) => (r.id === selectedRole.id ? { ...r, permissions: updated } : r))
    );
  };

  const handleSavePermissions = () => {
    toast.success(`Matriz de permissões do perfil "${selectedRole.name}" atualizada com sucesso!`);
  };

  const onSubmit = (data: RoleFormData) => {
    if (editingRole) {
      const updatedRoles = roles.map((r) =>
        r.id === editingRole.id ? { ...r, name: data.name, description: data.description } : r
      );
      setRoles(updatedRoles);
      if (selectedRole.id === editingRole.id) {
        setSelectedRole({ ...selectedRole, name: data.name, description: data.description });
      }
      toast.success(`Perfil "${data.name}" atualizado com sucesso!`);
    } else {
      const newRole: RoleItem = {
        id: Date.now(),
        name: data.name,
        description: data.description,
        usersCount: 0,
        permissions: ['leads.manage'],
      };
      setRoles((prev) => [...prev, newRole]);
      setSelectedRole(newRole);
      setActivePermissions(newRole.permissions);
      toast.success(`Perfil "${data.name}" criado com sucesso!`);
    }
    setIsModalOpen(false);
  };

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <Shield className="w-7 h-7 text-accent" />
            Perfis & Matriz de Permissões
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Defina perfis de acesso e atribua permissões granulares no sistema.
          </p>
        </div>
        <Button variant="accent" leftIcon={<Plus className="w-4 h-4" />} onClick={handleOpenCreateModal}>
          Novo Perfil
        </Button>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Lista de Perfis (1 Coluna) */}
        <div className="space-y-3">
          {roles.map((role) => (
            <div
              key={role.id}
              onClick={() => handleSelectRole(role)}
              className={`p-4 rounded-xl border transition-all cursor-pointer ${
                selectedRole.id === role.id
                  ? 'bg-white dark:bg-slate-800 border-accent shadow-md ring-1 ring-accent'
                  : 'bg-white dark:bg-slate-800/60 border-slate-200 dark:border-slate-700 hover:border-slate-300'
              }`}
            >
              <div className="flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <Shield className="w-4 h-4 text-accent" />
                  <h3 className="font-semibold text-sm text-slate-900 dark:text-slate-100">{role.name}</h3>
                </div>
                <div className="flex items-center gap-2">
                  <Badge variant="neutral">{role.usersCount} usuários</Badge>
                  <button
                    onClick={(e) => handleOpenEditModal(e, role)}
                    className="p-1 text-slate-400 hover:text-accent transition-colors"
                    title="Editar nome/descrição"
                  >
                    <Edit2 className="w-3.5 h-3.5" />
                  </button>
                  <button
                    onClick={(e) => handleDeleteRole(e, role)}
                    className="p-1 text-slate-400 hover:text-rose-600 transition-colors"
                    title="Excluir perfil"
                  >
                    <Trash2 className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
              <p className="text-xs text-slate-500 mt-2 line-clamp-2">{role.description}</p>
            </div>
          ))}
        </div>

        {/* Matriz de Permissões (2 Colunas) */}
        <Card
          title={`Matriz de Permissões: ${selectedRole.name}`}
          subtitle="Selecione as permissões ativas para este perfil de usuário"
          className="lg:col-span-2"
          headerAction={
            <Button variant="accent" size="sm" onClick={handleSavePermissions}>
              Salvar Matriz
            </Button>
          }
        >
          <div className="space-y-4">
            {['Usuários', 'Segurança', 'Operacional', 'Sistema', 'Relatórios'].map((category) => {
              const categoryPerms = availablePermissions.filter((p) => p.category === category);
              if (categoryPerms.length === 0) return null;

              return (
                <div key={category} className="space-y-2">
                  <h4 className="text-xs font-bold text-slate-400 uppercase tracking-wider">{category}</h4>
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                    {categoryPerms.map((perm) => {
                      const isChecked = activePermissions.includes(perm.id);
                      return (
                        <div
                          key={perm.id}
                          onClick={() => togglePermission(perm.id)}
                          className={`p-3 rounded-lg border flex items-center justify-between cursor-pointer transition-all ${
                            isChecked
                              ? 'bg-blue-50/60 border-blue-200 dark:bg-blue-950/30 dark:border-blue-800'
                              : 'bg-slate-50/40 border-slate-200 dark:bg-slate-800/40 dark:border-slate-700'
                          }`}
                        >
                          <span className="text-xs font-medium text-slate-800 dark:text-slate-200 flex items-center gap-2">
                            <KeyRound className="w-3.5 h-3.5 text-slate-400" />
                            {perm.label}
                          </span>
                          <div
                            className={`w-5 h-5 rounded-md flex items-center justify-center border transition-all ${
                              isChecked
                                ? 'bg-accent border-accent text-white'
                                : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700'
                            }`}
                          >
                            {isChecked && <Check className="w-3.5 h-3.5 stroke-[3]" />}
                          </div>
                        </div>
                      );
                    })}
                  </div>
                </div>
              );
            })}
          </div>
        </Card>
      </div>

      {/* Modal Criar/Editar Perfil */}
      <Modal
        isOpen={isModalOpen}
        onClose={() => setIsModalOpen(false)}
        title={editingRole ? 'Editar Perfil' : 'Novo Perfil de Acesso'}
      >
        <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Nome do Perfil
            </label>
            <input
              type="text"
              {...register('name')}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              placeholder="ex: Supervisor de Vendas"
            />
            {errors.name && <p className="text-xs text-rose-500 mt-1">{errors.name.message}</p>}
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Descrição do Perfil
            </label>
            <textarea
              {...register('description')}
              rows={3}
              className="w-full px-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent text-slate-900 dark:text-slate-100"
              placeholder="Descreva as responsabilidades e escopo de acesso deste perfil..."
            />
            {errors.description && <p className="text-xs text-rose-500 mt-1">{errors.description.message}</p>}
          </div>

          <div className="flex justify-end gap-2 pt-4 border-t border-slate-100 dark:border-slate-700">
            <Button variant="secondary" type="button" onClick={() => setIsModalOpen(false)}>
              Cancelar
            </Button>
            <Button variant="accent" type="submit" isLoading={isSubmitting}>
              {editingRole ? 'Salvar Alterações' : 'Criar Perfil'}
            </Button>
          </div>
        </form>
      </Modal>
    </div>
  );
};

