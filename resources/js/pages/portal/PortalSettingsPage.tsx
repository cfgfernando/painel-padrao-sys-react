import React, { useState, useEffect } from 'react';
import { Card } from '@/components/ui/Card';
import { Button } from '@/components/ui/Button';
import { Badge } from '@/components/ui/Badge';
import { Layout, Layers, Save, Palette, Plus, Eye, Check } from 'lucide-react';
import toast from 'react-hot-toast';

export interface PortalSection {
  id: number;
  name: string;
  key: string;
  order: number;
  isActive: boolean;
  fieldsCount: number;
}

const defaultSections: PortalSection[] = [
  { id: 1, name: 'Hero / Banner Principal', key: 'hero', order: 1, isActive: true, fieldsCount: 4 },
  { id: 2, name: 'Sobre a Empresa', key: 'about', order: 2, isActive: true, fieldsCount: 3 },
  { id: 3, name: 'Nossos Serviços / Recursos', key: 'services', order: 3, isActive: true, fieldsCount: 6 },
  { id: 4, name: 'Depoimentos de Clientes', key: 'testimonials', order: 4, isActive: true, fieldsCount: 5 },
  { id: 5, name: 'Formulário de Contato', key: 'contact', order: 5, isActive: true, fieldsCount: 2 },
];

export const PortalSettingsPage: React.FC = () => {
  const [activeTab, setActiveTab] = useState<'general' | 'sections'>('general');

  const [generalSettings, setGeneralSettings] = useState({
    heroTitle: 'Transforme a Gestão do seu Negócio',
    heroSubtitle: 'Soluções corporativas completas com alta performance e integração.',
    primaryColor: '#2563eb',
    theme: 'corporate',
    contactEmail: 'contato@empresa.com.br',
    whatsappNumber: '(41) 99999-8888',
  });

  const [sections, setSections] = useState<PortalSection[]>(defaultSections);

  useEffect(() => {
    const savedGen = localStorage.getItem('portal_settings');
    if (savedGen) {
      try { setGeneralSettings(JSON.parse(savedGen)); } catch (e) {}
    }
    const savedSec = localStorage.getItem('portal_sections');
    if (savedSec) {
      try { setSections(JSON.parse(savedSec)); } catch (e) {}
    }
  }, []);

  const handleGeneralChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) => {
    const { name, value } = e.target;
    setGeneralSettings((prev) => ({ ...prev, [name]: value }));
  };

  const handleSaveGeneral = (e: React.FormEvent) => {
    e.preventDefault();
    localStorage.setItem('portal_settings', JSON.stringify(generalSettings));
    localStorage.setItem('portal_sections', JSON.stringify(sections));
    toast.success('Configurações e temas da Landing Page salvos e ativos!');
  };

  const toggleSectionStatus = (id: number) => {
    const updated = sections.map((s) => (s.id === id ? { ...s, isActive: !s.isActive } : s));
    setSections(updated);
    localStorage.setItem('portal_sections', JSON.stringify(updated));
    toast.success('Status da seção alterado!');
  };

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
            <Layout className="w-7 h-7 text-accent" />
            Configuração & Estilização da Landing Page
          </h1>
          <p className="text-xs text-slate-500 dark:text-slate-400">
            Personalize o tema visual, título hero, whatsapp e visibilidade das seções em tempo real.
          </p>
        </div>

        <Button
          variant="outline"
          size="sm"
          leftIcon={<Eye className="w-4 h-4" />}
          onClick={() => window.open('/', '_blank')}
        >
          Visualizar Landing Page
        </Button>
      </div>

      {/* Tabs */}
      <div className="flex border-b border-slate-200 dark:border-slate-700 space-x-6 overflow-x-auto pb-0.5">
        <button
          onClick={() => setActiveTab('general')}
          className={`pb-3 text-xs font-semibold border-b-2 flex items-center gap-2 transition-colors ${
            activeTab === 'general'
              ? 'border-accent text-accent font-bold'
              : 'border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
          }`}
        >
          <Palette className="w-4 h-4" />
          Configurações Gerais & Estilo
        </button>
        <button
          onClick={() => setActiveTab('sections')}
          className={`pb-3 text-xs font-semibold border-b-2 flex items-center gap-2 transition-colors ${
            activeTab === 'sections'
              ? 'border-accent text-accent font-bold'
              : 'border-transparent text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
          }`}
        >
          <Layers className="w-4 h-4" />
          Seções Dinâmicas ({sections.length})
        </button>
      </div>

      {/* Conteúdo Aba Geral */}
      {activeTab === 'general' && (
        <form onSubmit={handleSaveGeneral} className="space-y-6">
          <Card title="Hero Banner & Textos Principais" subtitle="Textos exibidos no topo da página pública">
            <div className="space-y-4">
              <div>
                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                  Título Principal (Hero Title)
                </label>
                <input
                  type="text"
                  name="heroTitle"
                  value={generalSettings.heroTitle}
                  onChange={handleGeneralChange}
                  className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                  Subtítulo / Descrição Curta
                </label>
                <textarea
                  rows={2}
                  name="heroSubtitle"
                  value={generalSettings.heroSubtitle}
                  onChange={handleGeneralChange}
                  className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
                />
              </div>
            </div>
          </Card>

          <Card title="Aparência & Paleta de Cores" subtitle="Selecione o tema de cores ativo no site público">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              {[
                { key: 'corporate', label: 'Corporativo (Azul & Navy)', color: 'bg-blue-600' },
                { key: 'dark', label: 'Dark Mode Sleek (Slate)', color: 'bg-slate-900' },
                { key: 'vibrant', label: 'Vibrant Emerald (Verde)', color: 'bg-emerald-600' },
              ].map((t) => (
                <div
                  key={t.key}
                  onClick={() => setGeneralSettings({ ...generalSettings, theme: t.key })}
                  className={`p-4 rounded-xl border cursor-pointer transition-all ${
                    generalSettings.theme === t.key
                      ? 'border-accent bg-blue-50/50 dark:bg-blue-950/40 shadow-sm ring-1 ring-accent'
                      : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'
                  }`}
                >
                  <div className="flex items-center justify-between mb-2">
                    <span className={`w-6 h-6 rounded-full ${t.color}`} />
                    {generalSettings.theme === t.key && <Check className="w-4 h-4 text-accent" />}
                  </div>
                  <div className="font-semibold text-xs text-slate-900 dark:text-slate-100">{t.label}</div>
                </div>
              ))}
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
              <div>
                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                  E-mail de Contato Exibido
                </label>
                <input
                  type="email"
                  name="contactEmail"
                  value={generalSettings.contactEmail}
                  onChange={handleGeneralChange}
                  className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                  WhatsApp de Atendimento
                </label>
                <input
                  type="text"
                  name="whatsappNumber"
                  value={generalSettings.whatsappNumber}
                  onChange={handleGeneralChange}
                  className="w-full px-3 py-2 text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent"
                />
              </div>
            </div>
          </Card>

          <div className="flex justify-end">
            <Button variant="accent" type="submit" leftIcon={<Save className="w-4 h-4" />}>
              Salvar e Aplicar Estilos
            </Button>
          </div>
        </form>
      )}

      {/* Conteúdo Aba Seções */}
      {activeTab === 'sections' && (
        <div className="space-y-4">
          <Card title="Controle de Seções Exibidas" subtitle="Ative ou oculte blocos da página pública em tempo real">
            <div className="space-y-3">
              {sections.map((section) => (
                <div
                  key={section.id}
                  className="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/80 rounded-xl border border-slate-200 dark:border-slate-700"
                >
                  <div className="flex items-center gap-3">
                    <div className="w-8 h-8 rounded-lg bg-blue-50 text-accent font-bold flex items-center justify-center text-xs">
                      #{section.order}
                    </div>
                    <div>
                      <div className="font-semibold text-sm text-slate-900 dark:text-slate-100 flex items-center gap-2">
                        {section.name}
                        <code className="text-[10px] bg-slate-200 dark:bg-slate-700 px-1.5 py-0.5 rounded font-mono text-slate-600 dark:text-slate-300">
                          {section.key}
                        </code>
                      </div>
                    </div>
                  </div>

                  <div className="flex items-center gap-3">
                    <Badge variant={section.isActive ? 'success' : 'neutral'}>
                      {section.isActive ? 'EXIBINDO NO SITE' : 'OCULTA'}
                    </Badge>

                    <Button
                      variant={section.isActive ? 'outline' : 'accent'}
                      size="sm"
                      onClick={() => toggleSectionStatus(section.id)}
                    >
                      {section.isActive ? 'Ocultar' : 'Exibir'}
                    </Button>
                  </div>
                </div>
              ))}
            </div>
          </Card>
        </div>
      )}
    </div>
  );
};
