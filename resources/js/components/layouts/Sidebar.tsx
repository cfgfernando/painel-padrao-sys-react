import React from 'react';
import { NavLink } from 'react-router-dom';
import {
  LayoutDashboard,
  Users,
  Shield,
  KeyRound,
  FolderGit2,
  Settings,
  History,
  UserCheck,
  ChevronRight,
  Sparkles,
  Layout,
  X,
} from 'lucide-react';

interface SidebarProps {
  isOpen: boolean;
  onClose: () => void;
}

export const Sidebar: React.FC<SidebarProps> = ({ isOpen, onClose }) => {
  const navigation = [
    {
      category: 'PRINCIPAL',
      items: [
        { name: 'Dashboard', path: '/admin/dashboard', icon: LayoutDashboard },
        { name: 'Leads & Contatos', path: '/admin/leads', icon: UserCheck },
      ],
    },
    {
      category: 'LANDING PAGE',
      items: [
        { name: 'Gestão do Site Público', path: '/admin/portal/settings', icon: Layout },
      ],
    },
    {
      category: 'ADMINISTRAÇÃO',
      items: [
        { name: 'Gestão de Usuários', path: '/admin/users', icon: Users },
        { name: 'Perfis de Acesso (Roles)', path: '/admin/roles', icon: Shield },
        { name: 'Permissões do Sistema', path: '/admin/permissions', icon: KeyRound },
        { name: 'Navegação & Menus', path: '/admin/menus', icon: FolderGit2 },
      ],
    },
    {
      category: 'SISTEMA',
      items: [
        { name: 'Trilha de Auditoria', path: '/admin/logs', icon: History },
        { name: 'Configurações Globais', path: '/admin/settings', icon: Settings },
      ],
    },
  ];

  return (
    <>
      {/* Overlay Mobile */}
      {isOpen && (
        <div
          className="fixed inset-0 z-40 bg-slate-900/60 lg:hidden backdrop-blur-sm transition-opacity"
          onClick={onClose}
        />
      )}

      <aside
        className={`fixed top-0 left-0 z-50 h-full w-64 bg-[#0f172a] text-slate-300 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 ${
          isOpen ? 'translate-x-0' : '-translate-x-full'
        } border-r border-slate-800`}
      >
        <div className="h-16 flex items-center justify-between px-6 bg-slate-900/80 border-b border-slate-800">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-accent flex items-center justify-center text-white shadow-md">
              <Sparkles className="w-5 h-5" />
            </div>
            <div>
              <h1 className="font-bold text-white tracking-wide text-sm">ERP PAINEL</h1>
              <span className="text-[10px] text-accent font-semibold tracking-wider uppercase">Enterprise</span>
            </div>
          </div>
          <button
            onClick={onClose}
            className="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Links de Navegação */}
        <div className="flex-1 overflow-y-auto px-4 py-6 space-y-6">
          {navigation.map((group, groupIdx) => (
            <div key={groupIdx}>
              <div className="px-3 mb-2 text-[11px] font-semibold text-slate-500 tracking-wider uppercase">
                {group.category}
              </div>
              <ul className="space-y-1">
                {group.items.map((item) => {
                  const Icon = item.icon;
                  return (
                    <li key={item.path}>
                      <NavLink
                        to={item.path}
                        className={({ isActive }) =>
                          `flex items-center justify-between px-3.5 py-2.5 rounded-lg text-sm font-medium transition-all ${
                            isActive
                              ? 'bg-accent text-white font-semibold shadow-sm'
                              : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
                          }`
                        }
                        onClick={onClose}
                      >
                        <div className="flex items-center gap-3">
                          <Icon className="w-4 h-4" />
                          <span>{item.name}</span>
                        </div>
                        <ChevronRight className="w-3.5 h-3.5 opacity-60" />
                      </NavLink>
                    </li>
                  );
                })}
              </ul>
            </div>
          ))}
        </div>

        {/* Rodapé da Sidebar */}
        <div className="p-4 border-t border-slate-800 bg-slate-900/40 text-xs text-slate-500 text-center">
          Painel React v1.0 &copy; {new Date().getFullYear()}
        </div>
      </aside>
    </>
  );
};
