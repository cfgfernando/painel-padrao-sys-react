<x-app-layout>
    @section('title', 'Configurações do Portal')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-[#111827] tracking-tight font-libre">Portal Público</h2>
                <p class="text-slate-500 mt-1 font-medium font-libre">Personalize os textos, imagens e links do portal externo.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <x-button variant="secondary" href="{{ route('admin.portal.sections.index') }}">
                    <span class="material-symbols-outlined text-[18px]">settings_applications</span>
                    Gerenciar Estrutura
                </x-button>
                <x-button variant="primary" href="{{ route('portal.index') }}" target="_blank">
                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    Acessar Portal
                </x-button>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-[8px] text-sm font-bold mb-4 font-libre">
                {{ session('success') }}
            </div>
        @endif

        <x-card class="!p-0 overflow-hidden">
            <form action="{{ route('admin.portal.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6" novalidate>
                @csrf
                
                <!-- Tab Navigation -->
                <div class="flex border-b border-slate-200 mb-8 overflow-x-auto hide-scrollbar">
                    @foreach($sections as $section)
                        <button type="button" class="tab-btn whitespace-nowrap px-6 py-4 text-sm font-semibold text-slate-500 border-b-2 border-transparent hover:text-slate-800 transition-colors font-libre" data-target="tab-{{ $section->slug }}">
                            {{ $section->title }}
                        </button>
                    @endforeach
                </div>

                <!-- Tab Contents -->
                <div class="min-h-[300px]">
                    @foreach($sections as $section)
                        <div id="tab-{{ $section->slug }}" class="tab-content hidden mb-10 animate-fade-in">
                            <h3 class="text-lg font-bold text-[#111827] mb-6 font-libre">{{ $section->title }}</h3>
                            
                            @if($section->settings->isEmpty())
                                <div class="text-center py-8 text-slate-400 font-medium">Nenhuma configuração definida nesta aba.</div>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($section->settings as $setting)
                                        <div class="{{ $setting->type === 'text' ? 'col-span-1 md:col-span-2' : '' }}">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono mb-1.5">{{ $setting->label ?? $setting->key }}</label>
                                            
                                            @if($setting->type === 'text')
                                                <textarea name="{{ $setting->key }}" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all">{{ $setting->value }}</textarea>
                                            @elseif($setting->type === 'image')
                                                <div class="flex items-center gap-4 bg-slate-50 p-3 rounded-lg border border-slate-200">
                                                    @if($setting->value)
                                                        <img src="{{ $setting->value }}" alt="Preview" class="h-16 w-16 object-cover rounded-lg border border-slate-200 bg-white shadow-sm">
                                                    @endif
                                                    <input type="file" name="{{ $setting->key }}" class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all outline-none">
                                                </div>
                                                <p class="text-[10px] text-slate-500 font-mono mt-1.5">Deixe em branco se não quiser alterar a imagem atual.</p>
                                            @elseif($setting->type === 'url')
                                                <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all" placeholder="https://...">
                                            @else
                                                <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 outline-none transition-all">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-6 border-t border-slate-200 flex justify-end">
                    <x-button variant="primary" type="submit">
                        Salvar Configurações
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <script>
        (function() {
            const tabs = document.querySelectorAll('.tab-btn');
            const contents = document.querySelectorAll('.tab-content');
            
            if(tabs.length === 0) return;

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Reset all
                    tabs.forEach(t => {
                        t.classList.remove('border-blue-600', 'text-blue-600');
                        t.classList.add('border-transparent', 'text-slate-500');
                    });
                    contents.forEach(c => c.classList.add('hidden'));
                    
                    // Activate clicked
                    tab.classList.remove('border-transparent', 'text-slate-500');
                    tab.classList.add('border-blue-600', 'text-blue-600');
                    const target = document.getElementById(tab.dataset.target);
                    if(target) target.classList.remove('hidden');
                });
            });
            
            // Activate first tab
            tabs[0].click();
        })();
    </script>
</x-app-layout>
