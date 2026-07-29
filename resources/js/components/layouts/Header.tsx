import React, { useState } from 'react';
import { Menu, Search, Bell, Sun, Moon, LogOut, User as UserIcon } from 'lucide-react';
import { Menu as HeadlessMenu, Transition } from '@headlessui/react';

interface HeaderProps {
  onToggleSidebar: () => void;
}

export const Header: React.FC<HeaderProps> = ({ onToggleSidebar }) => {
  const [darkMode, setDarkMode] = useState(false);

  const toggleTheme = () => {
    setDarkMode(!darkMode);
    if (!darkMode) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  };

  return (
    <header className="h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
      <div className="flex items-center gap-4">
        <button
          onClick={onToggleSidebar}
          className="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700"
        >
          <Menu className="w-5 h-5" />
        </button>

        {/* Input de Pesquisa Global */}
        <div className="relative hidden md:block w-72">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
          <input
            type="text"
            placeholder="Pesquisar..."
            className="w-full pl-9 pr-4 py-1.5 text-xs bg-slate-100 dark:bg-slate-700/60 border border-transparent rounded-lg focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:border-accent text-slate-900 dark:text-slate-100"
          />
        </div>
      </div>

      {/* Controles do Usuário & Ações */}
      <div className="flex items-center gap-3">
        {/* Toggle Dark Mode */}
        <button
          onClick={toggleTheme}
          className="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
          title="Alternar Tema"
        >
          {darkMode ? <Sun className="w-5 h-5" /> : <Moon className="w-5 h-5" />}
        </button>

        {/* Botão de Notificação com Badge */}
        <div className="relative">
          <button className="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
            <Bell className="w-5 h-5" />
            <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-emerald-500 rounded-full ring-2 ring-white dark:ring-slate-800" />
          </button>
        </div>

        <div className="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1" />

        {/* Dropdown de Perfil */}
        <HeadlessMenu as="div" className="relative">
          <HeadlessMenu.Button className="flex items-center gap-3 p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none">
            <div className="w-9 h-9 rounded-full bg-accent text-white font-bold flex items-center justify-center text-sm shadow-sm">
              AD
            </div>
            <div className="hidden sm:block text-left">
              <div className="text-xs font-semibold text-slate-800 dark:text-slate-100">Administrador</div>
              <div className="text-[10px] text-slate-500 dark:text-slate-400">admin@sistema.com</div>
            </div>
          </HeadlessMenu.Button>

          <Transition
            as={React.Fragment}
            enter="transition ease-out duration-100"
            enterFrom="transform opacity-0 scale-95"
            enterTo="transform opacity-100 scale-100"
            leave="transition ease-in duration-75"
            leaveFrom="transform opacity-100 scale-100"
            leaveTo="transform opacity-0 scale-95"
          >
            <HeadlessMenu.Items className="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1 focus:outline-none">
              <HeadlessMenu.Item>
                {({ active }) => (
                  <a
                    href="/admin/profile"
                    className={`flex items-center gap-2 px-4 py-2 text-xs font-medium ${
                      active ? 'bg-slate-100 dark:bg-slate-700 text-slate-900 dark:text-slate-100' : 'text-slate-700 dark:text-slate-300'
                    }`}
                  >
                    <UserIcon className="w-4 h-4" />
                    Meu Perfil
                  </a>
                )}
              </HeadlessMenu.Item>
              <div className="border-t border-slate-100 dark:border-slate-700 my-1" />
              <HeadlessMenu.Item>
                {({ active }) => (
                  <button
                    onClick={async () => {
                      try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const axios = (await import('axios')).default;
                        await axios.post('/logout', {}, {
                          headers: { 'X-CSRF-TOKEN': token || '', 'Accept': 'application/json' }
                        });
                      } finally {
                        window.location.href = '/login';
                      }
                    }}
                    className={`w-full flex items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 ${
                      active ? 'bg-rose-50 dark:bg-rose-950/30' : ''
                    }`}
                  >
                    <LogOut className="w-4 h-4" />
                    Sair do Sistema
                  </button>
                )}
              </HeadlessMenu.Item>
            </HeadlessMenu.Items>
          </Transition>
        </HeadlessMenu>
      </div>
    </header>
  );
};
