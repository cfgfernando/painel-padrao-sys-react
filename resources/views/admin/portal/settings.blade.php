@extends('layouts.app')

@section('title', 'Gestão de Tema & Portal')

@section('content')
<div class="space-y-6 animate-reveal-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#111827] tracking-tight">Tema & Portal Público</h2>
            <p class="text-slate-500 mt-1 text-sm font-medium">Selecione o modelo de Landing Page/Site e personalize todos os textos e mídias.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('portal.index') }}" target="_blank" class="px-5 py-2.5 bg-[#1351b4] hover:bg-blue-700 text-white rounded-xl text-xs font-extrabold tracking-wider uppercase transition-all shadow-sm flex items-center gap-2">
                <i class="fas fa-external-link-alt"></i> Visualizar Portal Ao Vivo
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-bold flex items-center gap-2 shadow-sm">
            <i class="fas fa-check-circle text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.portal.settings.update') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        
        <!-- Seletor Visual de Temas da Landing Page -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-magic text-[#1351b4]"></i> Seletor de Modelo de Landing Page / Site
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5 font-medium">Clique no card do modelo desejado e depois clique em "Salvar Alterações".</p>
                </div>
            </div>

            @php
                $currentTheme = \App\Models\SystemSetting::get('landing_page_theme', \App\Models\PortalSetting::getValue('landing_page_theme', 'corporate'));
                $themes = [
                    'corporate' => ['icon' => '🏢', 'name' => 'Corporativo / Geral', 'desc' => 'Hero expansivo, serviços, diferenciais, depoimentos, FAQ e formulário de leads.'],
                    'saas' => ['icon' => '🚀', 'name' => 'SaaS / Produto', 'desc' => 'Focado em aplicativos e software. Mockups de telas, tabela de preços e captura rápida.'],
                    'institutional' => ['icon' => '🏛️', 'name' => 'Site Institucional', 'desc' => 'Estrutura de site institucional completo com menu navegável, história da empresa e mapa.'],
                    'minimal' => ['icon' => '✨', 'name' => 'Minimalista / Agência', 'desc' => 'Design limpo, tipografia forte, foco em portfólio direto e formulário simplificado.']
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($themes as $key => $theme)
                    <label onclick="selectThemeCard(this)" class="theme-card relative flex flex-col p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 hover:border-blue-500 {{ $currentTheme === $key ? 'border-[#1351b4] bg-blue-50/30 shadow-sm' : 'border-slate-200 bg-white' }}">
                        <div class="flex items-center justify-between mb-3 pointer-events-none">
                            <span class="text-3xl">{{ $theme['icon'] }}</span>
                            <input type="radio" name="landing_page_theme" value="{{ $key }}" class="theme-radio w-5 h-5 text-blue-600 focus:ring-blue-500" {{ $currentTheme === $key ? 'checked' : '' }}>
                        </div>
                        <span class="font-extrabold text-slate-800 text-sm pointer-events-none">{{ $theme['name'] }}</span>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed pointer-events-none flex-grow">{{ $theme['desc'] }}</p>
                        
                        <div class="badge-container mt-4 h-6 flex items-center pointer-events-none">
                            @if($currentTheme === $key)
                                <span class="theme-badge inline-block text-[10px] font-bold uppercase font-mono px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 w-max">Ativo Agora</span>
                            @endif
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Formulários das Seções -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- Tab Navigation -->
            <div class="flex border-b border-slate-200 overflow-x-auto hide-scrollbar bg-slate-50 p-2 gap-1">
                @foreach($sections as $index => $section)
                    <button type="button" 
                            onclick="switchPortalTab('tab-{{ $section->slug }}', this)" 
                            class="tab-btn whitespace-nowrap px-4 py-2.5 text-xs font-bold rounded-xl transition-all cursor-pointer {{ $index === 0 ? 'bg-[#1c2434] text-white' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-200/50' }}">
                        {{ $section->title ?? $section->name }}
                    </button>
                @endforeach
            </div>

            <!-- Tab Contents -->
            <div class="min-h-[300px] p-6">
                @foreach($sections as $index => $section)
                    <div id="tab-{{ $section->slug }}" class="tab-content {{ $index === 0 ? '' : 'hidden' }} animate-fade-in">
                        <h3 class="text-base font-extrabold text-slate-800 mb-6 border-b border-slate-100 pb-3">{{ $section->title ?? $section->name }}</h3>
                        
                        @if($section->settings->isEmpty())
                            <div class="text-center py-8 text-slate-400 font-medium text-sm">Nenhuma configuração definida nesta aba.</div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($section->settings as $setting)
                                    <div class="{{ $setting->type === 'text' ? 'col-span-1 md:col-span-2' : '' }}">
                                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $setting->label ?? $setting->key }}</label>
                                        
                                        @if($setting->type === 'text')
                                            <textarea name="{{ $setting->key }}" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all">{{ $setting->value }}</textarea>
                                        @elseif($setting->type === 'image')
                                            <div class="flex items-center gap-4 bg-slate-50 p-3 rounded-xl border border-slate-200">
                                                @if($setting->value)
                                                    <img src="{{ $setting->value }}" alt="Preview" class="h-14 w-14 object-cover rounded-lg border border-slate-200 bg-white shadow-sm">
                                                @endif
                                                <input type="file" name="{{ $setting->key }}" class="w-full text-xs text-slate-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all outline-none">
                                            </div>
                                        @elseif($setting->type === 'color')
                                            <div class="flex items-center gap-3">
                                                <input type="color" name="{{ $setting->key }}" value="{{ $setting->value ?? '#1351b4' }}" class="h-10 w-16 p-1 bg-white border border-slate-200 rounded-lg cursor-pointer">
                                                <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-sm font-mono">
                                            </div>
                                        @else
                                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition-all">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="p-6 border-t border-slate-200 bg-slate-50 flex justify-end">
                <button type="submit" class="px-6 py-3.5 bg-[#1351b4] hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md flex items-center gap-2 cursor-pointer">
                    <i class="fas fa-save"></i> Salvar Alterações do Portal
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function selectThemeCard(cardElement) {
        const radio = cardElement.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }

        // Reseta todos os cards de tema
        document.querySelectorAll('.theme-card').forEach(card => {
            card.classList.remove('border-[#1351b4]', 'bg-blue-50/30', 'shadow-sm');
            card.classList.add('border-slate-200', 'bg-white');
            
            const badgeContainer = card.querySelector('.badge-container');
            if (badgeContainer) {
                badgeContainer.innerHTML = '';
            }
        });

        // Aplica o destaque e insere a pílula visual de seleção
        cardElement.classList.remove('border-slate-200', 'bg-white');
        cardElement.classList.add('border-[#1351b4]', 'bg-blue-50/30', 'shadow-sm');

        const badgeContainer = cardElement.querySelector('.badge-container');
        if (badgeContainer) {
            badgeContainer.innerHTML = '<span class="theme-badge inline-block text-[10px] font-bold uppercase font-mono px-2.5 py-1 rounded-lg bg-[#1351b4] text-white w-max">SELECIONADO — Clique em Salvar</span>';
        }
    }

    function switchPortalTab(targetId, btnElement) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#1c2434]', 'text-white');
            btn.classList.add('text-slate-500');
        });

        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        btnElement.classList.remove('text-slate-500');
        btnElement.classList.add('bg-[#1c2434]', 'text-white');

        const target = document.getElementById(targetId);
        if (target) {
            target.classList.remove('hidden');
        }
    }
</script>
@endpush
