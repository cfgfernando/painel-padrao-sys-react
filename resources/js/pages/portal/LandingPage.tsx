import React, { useState, useEffect } from 'react';
import { Sparkles, ArrowRight, ShieldCheck, Zap, Users, PhoneCall, Mail, CheckCircle2 } from 'lucide-react';
import toast from 'react-hot-toast';
import { PortalSection } from './PortalSettingsPage';

export const LandingPage: React.FC = () => {
  const [settings, setSettings] = useState({
    heroTitle: 'Transforme a Gestão do seu Negócio',
    heroSubtitle: 'Soluções corporativas completas com alta performance e integração.',
    primaryColor: '#2563eb',
    theme: 'corporate',
    contactEmail: 'contato@empresa.com.br',
    whatsappNumber: '(41) 99999-8888',
  });

  const [sections, setSections] = useState<Record<string, boolean>>({
    hero: true,
    about: true,
    services: true,
    testimonials: true,
    contact: true,
  });

  const [contactForm, setContactForm] = useState({ name: '', email: '', phone: '', notes: '' });
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    const savedGen = localStorage.getItem('portal_settings');
    if (savedGen) {
      try { setSettings(JSON.parse(savedGen)); } catch (e) {}
    }
    const savedSec = localStorage.getItem('portal_sections');
    if (savedSec) {
      try {
        const list: PortalSection[] = JSON.parse(savedSec);
        const map: Record<string, boolean> = {};
        list.forEach((s) => (map[s.key] = s.isActive));
        setSections(map);
      } catch (e) {}
    }
  }, []);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setTimeout(() => {
      setLoading(false);
      toast.success('Solicitação enviada com sucesso! Entraremos em contato em breve.');
      setContactForm({ name: '', email: '', phone: '', notes: '' });
    }, 800);
  };

  // Temas dinâmicos
  const themeStyles = {
    corporate: {
      bg: 'bg-slate-900',
      text: 'text-white',
      accentBg: 'bg-blue-600',
      accentHover: 'hover:bg-blue-500',
      accentText: 'text-blue-400',
      cardBg: 'bg-slate-800',
      border: 'border-slate-700',
    },
    dark: {
      bg: 'bg-black',
      text: 'text-slate-100',
      accentBg: 'bg-indigo-600',
      accentHover: 'hover:bg-indigo-500',
      accentText: 'text-indigo-400',
      cardBg: 'bg-zinc-900',
      border: 'border-zinc-800',
    },
    vibrant: {
      bg: 'bg-slate-950',
      text: 'text-emerald-50',
      accentBg: 'bg-emerald-600',
      accentHover: 'hover:bg-emerald-500',
      accentText: 'text-emerald-400',
      cardBg: 'bg-slate-900',
      border: 'border-slate-800',
    },
  }[settings.theme || 'corporate'] || {
    bg: 'bg-slate-900',
    text: 'text-white',
    accentBg: 'bg-blue-600',
    accentHover: 'hover:bg-blue-500',
    accentText: 'text-blue-400',
    cardBg: 'bg-slate-800',
    border: 'border-slate-700',
  };

  return (
    <div className={`min-h-screen ${themeStyles.bg} ${themeStyles.text} font-sans transition-colors duration-300`}>
      {/* Top Navbar Pública */}
      <header className={`h-20 border-b ${themeStyles.border} px-6 lg:px-12 flex items-center justify-between sticky top-0 ${themeStyles.bg}/90 backdrop-blur-md z-50`}>
        <div className="flex items-center gap-3">
          <div className={`w-10 h-10 rounded-xl ${themeStyles.accentBg} flex items-center justify-center text-white shadow-lg`}>
            <Sparkles className="w-6 h-6" />
          </div>
          <span className="font-bold text-lg tracking-wide text-white">ERP SYSTEM</span>
        </div>

        <nav className="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
          {sections.hero !== false && <a href="#hero" className="hover:text-white transition-colors">Início</a>}
          {sections.services !== false && <a href="#recursos" className="hover:text-white transition-colors">Recursos</a>}
          {sections.contact !== false && <a href="#contato" className="hover:text-white transition-colors">Contato</a>}
        </nav>

        <div className="flex items-center gap-3">
          <a
            href={`https://wa.me/${settings.whatsappNumber.replace(/\D/g, '')}`}
            target="_blank"
            rel="noreferrer"
            className="hidden sm:flex items-center gap-2 text-xs font-semibold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-lg"
          >
            <PhoneCall className="w-3.5 h-3.5" /> {settings.whatsappNumber}
          </a>
          <a
            href="/admin/dashboard"
            className={`px-5 py-2.5 ${themeStyles.accentBg} ${themeStyles.accentHover} text-white text-sm font-semibold rounded-xl transition-all shadow-md`}
          >
            Painel Admin
          </a>
        </div>
      </header>

      {/* Hero Section */}
      {sections.hero !== false && (
        <section id="hero" className="py-24 px-6 lg:px-12 max-w-6xl mx-auto text-center space-y-8">
          <div className={`inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 ${themeStyles.accentText} text-xs font-semibold`}>
            <Sparkles className="w-4 h-4" /> Tema Ativo: {settings.theme.toUpperCase()}
          </div>
          <h1 className="text-4xl md:text-6xl font-extrabold text-white leading-tight tracking-tight max-w-4xl mx-auto">
            {settings.heroTitle}
          </h1>
          <p className="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto">
            {settings.heroSubtitle}
          </p>
          <div className="flex flex-col sm:flex-row justify-center gap-4 pt-4">
            <a
              href="#contato"
              className={`px-8 py-3.5 ${themeStyles.accentBg} ${themeStyles.accentHover} text-white font-semibold rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg`}
            >
              Solicitar Demonstração <ArrowRight className="w-5 h-5" />
            </a>
            <a
              href="/admin/dashboard"
              className={`px-8 py-3.5 ${themeStyles.cardBg} hover:bg-slate-700 text-slate-200 font-semibold rounded-xl transition-all border ${themeStyles.border}`}
            >
              Acessar o Painel
            </a>
          </div>
        </section>
      )}

      {/* Recursos principais */}
      {sections.services !== false && (
        <section id="recursos" className={`py-20 ${themeStyles.cardBg}/50 border-y ${themeStyles.border} px-6 lg:px-12`}>
          <div className="max-w-6xl mx-auto space-y-12">
            <div className="text-center space-y-3">
              <h2 className="text-3xl font-bold text-white">Recursos Projetados Para Crescimento</h2>
              <p className="text-slate-400 text-sm">Tecnologia de ponta para otimizar seus processos operacionais</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              <div className={`p-8 ${themeStyles.cardBg} rounded-2xl border ${themeStyles.border} space-y-4`}>
                <div className={`w-12 h-12 rounded-xl bg-blue-600/20 ${themeStyles.accentText} flex items-center justify-center`}>
                  <Zap className="w-6 h-6" />
                </div>
                <h3 className="text-xl font-bold text-white">Alta Velocidade</h3>
                <p className="text-slate-400 text-sm">Interface React ultra-rápida compilada via Vite com respostas instantâneas.</p>
              </div>

              <div className={`p-8 ${themeStyles.cardBg} rounded-2xl border ${themeStyles.border} space-y-4`}>
                <div className="w-12 h-12 rounded-xl bg-emerald-600/20 text-emerald-400 flex items-center justify-center">
                  <ShieldCheck className="w-6 h-6" />
                </div>
                <h3 className="text-xl font-bold text-white">Segurança Avançada</h3>
                <p className="text-slate-400 text-sm">Autenticação robusta com permissões granulares e trilha de auditoria completa.</p>
              </div>

              <div className={`p-8 ${themeStyles.cardBg} rounded-2xl border ${themeStyles.border} space-y-4`}>
                <div className="w-12 h-12 rounded-xl bg-purple-600/20 text-purple-400 flex items-center justify-center">
                  <Users className="w-6 h-6" />
                </div>
                <h3 className="text-xl font-bold text-white">Gestão de Leads</h3>
                <p className="text-slate-400 text-sm">Organize novos contatos, atribua equipes e acompanhe taxas de conversão em tempo real.</p>
              </div>
            </div>
          </div>
        </section>
      )}

      {/* Formulário de Contato */}
      {sections.contact !== false && (
        <section id="contato" className="py-24 px-6 lg:px-12 max-w-4xl mx-auto">
          <div className={`${themeStyles.cardBg} rounded-3xl border ${themeStyles.border} p-8 md:p-12 shadow-2xl space-y-8`}>
            <div className="text-center space-y-2">
              <h2 className="text-3xl font-bold text-white">Entre em Contato</h2>
              <p className="text-slate-400 text-sm">Dúvidas? Envie para <span className="text-slate-200 font-semibold">{settings.contactEmail}</span></p>
            </div>

            <form onSubmit={handleSubmit} className="space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-300 mb-1">Nome Completo</label>
                  <input
                    type="text"
                    required
                    value={contactForm.name}
                    onChange={(e) => setContactForm({ ...contactForm, name: e.target.value })}
                    className={`w-full px-4 py-3 ${themeStyles.bg} border ${themeStyles.border} rounded-xl text-sm text-white focus:outline-none focus:border-blue-500`}
                    placeholder="Seu nome"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-slate-300 mb-1">E-mail Corporativo</label>
                  <input
                    type="email"
                    required
                    value={contactForm.email}
                    onChange={(e) => setContactForm({ ...contactForm, email: e.target.value })}
                    className={`w-full px-4 py-3 ${themeStyles.bg} border ${themeStyles.border} rounded-xl text-sm text-white focus:outline-none focus:border-blue-500`}
                    placeholder="seuemail@empresa.com"
                  />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-300 mb-1">Telefone / WhatsApp</label>
                <input
                  type="text"
                  required
                  value={contactForm.phone}
                  onChange={(e) => setContactForm({ ...contactForm, phone: e.target.value })}
                  className={`w-full px-4 py-3 ${themeStyles.bg} border ${themeStyles.border} rounded-xl text-sm text-white focus:outline-none focus:border-blue-500`}
                  placeholder="(41) 99999-9999"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-300 mb-1">Mensagem ou Necessidade</label>
                <textarea
                  rows={3}
                  value={contactForm.notes}
                  onChange={(e) => setContactForm({ ...contactForm, notes: e.target.value })}
                  className={`w-full px-4 py-3 ${themeStyles.bg} border ${themeStyles.border} rounded-xl text-sm text-white focus:outline-none focus:border-blue-500`}
                  placeholder="Como podemos ajudar sua empresa?"
                />
              </div>

              <button
                type="submit"
                disabled={loading}
                className={`w-full py-4 ${themeStyles.accentBg} ${themeStyles.accentHover} text-white font-bold rounded-xl transition-all shadow-lg disabled:opacity-50`}
              >
                {loading ? 'Enviando...' : 'Enviar Solicitação'}
              </button>
            </form>
          </div>
        </section>
      )}

      {/* Footer */}
      <footer className={`py-8 border-t ${themeStyles.border} text-center text-xs text-slate-500`}>
        &copy; {new Date().getFullYear()} ERP System. Todos os direitos reservados.
      </footer>
    </div>
  );
};
