import React, { useState } from 'react';
import { Card } from '@/components/ui/Card';
import { Button } from '@/components/ui/Button';
import { Settings, Save, Globe, Mail, ShieldCheck } from 'lucide-react';
import toast from 'react-hot-toast';

export const SystemSettingsPage: React.FC = () => {
  const [form, setForm] = useState({
    siteName: 'ERP Admin System',
    supportEmail: 'suporte@empresa.com.br',
    timezone: 'America/Sao_Paulo',
    enableNotifications: true,
    maintenanceMode: false,
    maxLoginAttempts: 5,
  });

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
    const { name, value, type } = e.target;
    setForm((prev) => ({
      ...prev,
      [name]: type === 'checkbox' ? (e.target as HTMLInputElement).checked : value,
    }));
  };

  const handleSave = (e: React.FormEvent) => {
    e.preventDefault();
    toast.success('Configurações do sistema salvas com sucesso!');
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <Settings className="w-7 h-7 text-accent" />
            Configurações Globais do Sistema
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Ajuste parâmetros operacionais, e-mail de suporte e preferências gerais.
          </p>
        </div>
      </div>

      <form onSubmit={handleSave} className="space-y-6">
        <Card title="Geral e Identidade" subtitle="Informações básicas exibidas no portal e e-mails">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1 flex items-center gap-1.5">
                <Globe className="w-3.5 h-3.5 text-accent" /> Nome da Aplicação
              </label>
              <input
                type="text"
                name="siteName"
                value={form.siteName}
                onChange={handleChange}
                className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
              />
            </div>

            <div>
              <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1 flex items-center gap-1.5">
                <Mail className="w-3.5 h-3.5 text-accent" /> E-mail de Suporte
              </label>
              <input
                type="email"
                name="supportEmail"
                value={form.supportEmail}
                onChange={handleChange}
                className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
              />
            </div>
          </div>
        </Card>

        <Card title="Segurança & Notificações" subtitle="Parâmetros de proteção e alertas">
          <div className="space-y-4">
            <div className="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
              <div>
                <div className="font-semibold text-xs text-slate-900 dark:text-slate-100 flex items-center gap-2">
                  <ShieldCheck className="w-4 h-4 text-emerald-500" />
                  Modo Manutenção
                </div>
                <div className="text-[11px] text-slate-500">Bloqueia temporariamente acessos não administrativos.</div>
              </div>
              <input
                type="checkbox"
                name="maintenanceMode"
                checked={form.maintenanceMode}
                onChange={handleChange}
                className="w-4 h-4 text-accent rounded focus:ring-accent"
              />
            </div>

            <div className="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700">
              <div>
                <div className="font-semibold text-xs text-slate-900 dark:text-slate-100">
                  Notificações por E-mail
                </div>
                <div className="text-[11px] text-slate-500">Disparar alertas automáticos para novos leads cadastrados.</div>
              </div>
              <input
                type="checkbox"
                name="enableNotifications"
                checked={form.enableNotifications}
                onChange={handleChange}
                className="w-4 h-4 text-accent rounded focus:ring-accent"
              />
            </div>
          </div>
        </Card>

        <div className="flex justify-end">
          <Button variant="accent" type="submit" leftIcon={<Save className="w-4 h-4" />}>
            Salvar Configurações
          </Button>
        </div>
      </form>
    </div>
  );
};
