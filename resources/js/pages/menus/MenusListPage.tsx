import React, { useState } from 'react';
import { Card } from '@/components/ui/Card';
import { Button } from '@/components/ui/Button';
import { Badge } from '@/components/ui/Badge';
import { FolderGit2, Plus, GripVertical, Check, EyeOff, Trash2 } from 'lucide-react';
import toast from 'react-hot-toast';

interface MenuItemData {
  id: number;
  title: string;
  route: string;
  icon: string;
  isActive: boolean;
  category: string;
}

const mockMenus: MenuItemData[] = [
  { id: 1, title: 'Dashboard', route: '/admin/dashboard', icon: 'LayoutDashboard', isActive: true, category: 'PRINCIPAL' },
  { id: 2, title: 'Leads & Contatos', route: '/admin/leads', icon: 'UserCheck', isActive: true, category: 'PRINCIPAL' },
  { id: 3, title: 'Gestão de Usuários', route: '/admin/users', icon: 'Users', isActive: true, category: 'ADMINISTRAÇÃO' },
  { id: 4, title: 'Perfis e Permissões', route: '/admin/roles', icon: 'Shield', isActive: true, category: 'ADMINISTRAÇÃO' },
  { id: 5, title: 'Trilha de Auditoria', route: '/admin/logs', icon: 'History', isActive: true, category: 'SISTEMA' },
  { id: 6, title: 'Configurações Globais', route: '/admin/settings', icon: 'Settings', isActive: false, category: 'SISTEMA' },
];

export const MenusListPage: React.FC = () => {
  const [items, setItems] = useState<MenuItemData[]>(mockMenus);

  const toggleItemStatus = (id: number) => {
    setItems((prev) =>
      prev.map((item) => (item.id === id ? { ...item, isActive: !item.isActive } : item))
    );
    toast.success('Visibilidade do item de menu atualizada!');
  };

  const removeItem = (id: number) => {
    setItems((prev) => prev.filter((item) => item.id !== id));
    toast.success('Item de menu excluído.');
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <FolderGit2 className="w-7 h-7 text-accent" />
            Navegação & Menus Dinâmicos
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Configure as categorias, ordenação e itens exibidos na barra lateral (Sidebar).
          </p>
        </div>
        <Button variant="accent" leftIcon={<Plus className="w-4 h-4" />}>
          Novo Item de Menu
        </Button>
      </div>

      {['PRINCIPAL', 'ADMINISTRAÇÃO', 'SISTEMA'].map((cat) => {
        const catItems = items.filter((i) => i.category === cat);
        return (
          <Card key={cat} title={`Categoria: ${cat}`} subtitle="Arraste para reordenar ou altere o status">
            <div className="space-y-2">
              {catItems.map((item) => (
                <div
                  key={item.id}
                  className="flex items-center justify-between p-3.5 bg-slate-50 dark:bg-slate-800/80 rounded-xl border border-slate-200 dark:border-slate-700"
                >
                  <div className="flex items-center gap-3">
                    <GripVertical className="w-4 h-4 text-slate-400 cursor-grab" />
                    <div>
                      <div className="font-semibold text-sm text-slate-900 dark:text-slate-100">{item.title}</div>
                      <div className="text-xs text-slate-400 font-mono">{item.route}</div>
                    </div>
                  </div>

                  <div className="flex items-center gap-3">
                    <Badge variant={item.isActive ? 'success' : 'neutral'}>
                      {item.isActive ? 'ATIVO' : 'OCULTO'}
                    </Badge>

                    <button
                      onClick={() => toggleItemStatus(item.id)}
                      className="p-1.5 rounded-lg text-slate-500 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors"
                      title="Alternar Visibilidade"
                    >
                      {item.isActive ? <Check className="w-4 h-4 text-emerald-600" /> : <EyeOff className="w-4 h-4 text-slate-400" />}
                    </button>

                    <button
                      onClick={() => removeItem(item.id)}
                      className="p-1.5 rounded-lg text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40 transition-colors"
                      title="Excluir Item"
                    >
                      <Trash2 className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              ))}
            </div>
          </Card>
        );
      })}
    </div>
  );
};
