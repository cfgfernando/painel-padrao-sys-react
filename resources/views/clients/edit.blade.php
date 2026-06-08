<x-app-layout>
    @section('title', 'Editar Cliente')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex items-center gap-3">
            <a href="{{ route('clients.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center justify-center text-slate-500 hover:text-blue-600 hover:border-blue-200 transition-all">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Editar Cliente</h2>
                <p class="text-slate-500 mt-1 font-medium">Atualizando ficha de {{ $client->name }}.</p>
            </div>
        </div>

        <form action="{{ route('clients.update', $client) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            @method('PUT')

            <!-- COLUNA PRINCIPAL (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Sessão 1: Informações de Contato -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 space-y-5">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span class="material-symbols-outlined text-slate-400">person</span> Informações de Contato
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome Completo</label>
                            <input type="text" name="name" value="{{ old('name', $client->name) }}" required class="input-neo w-full text-slate-900" placeholder="Ex: João da Silva">
                            @error('name') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Telefone Celular</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $client->phone) }}" required class="input-neo flex-1 font-mono text-slate-900 tracking-wider" placeholder="(00) 00000-0000">
                                <a href="https://wa.me/55{{ preg_replace('/\D/', '', $client->phone) }}?text={{ urlencode('Olá ' . explode(' ', $client->name)[0] . ', aqui é da Barbearia Peregrinos...') }}" target="_blank" class="w-11 h-11 shrink-0 rounded-lg bg-green-50 text-green-600 border border-green-200/50 flex items-center justify-center hover:bg-green-100 transition-all" title="Enviar WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-xl"></i>
                                </a>
                            </div>
                            @error('phone') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">CPF <span class="text-rose-400">*</span></label>
                            <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $client->cpf ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $client->cpf) : '') }}" required class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="000.000.000-00">
                            @error('cpf') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[11px] text-slate-400 mt-1">O CPF é criptografado no banco de dados (AES).</p>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Status do Cliente</label>
                            <select name="is_active" class="input-neo w-full text-slate-900 font-medium">
                                <option value="1" {{ old('is_active', $client->is_active) == '1' ? 'selected' : '' }}>Ativo</option>
                                <option value="0" {{ old('is_active', $client->is_active) == '0' ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sessão 2: Perfil de Fidelização -->
                <div id="fidelity-card" class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 space-y-5 transition-colors duration-300">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span class="material-symbols-outlined text-slate-400">workspace_premium</span> Perfil de Fidelização
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Categoria</label>
                            <select name="category" id="category-select" class="input-neo w-full font-medium text-slate-900">
                                <option value="regular" {{ old('category', $client->category) == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="vip_monthly" {{ old('category', $client->category) == 'vip_monthly' ? 'selected' : '' }}>Mensalista VIP</option>
                            </select>
                            @error('category') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Data de Nascimento</label>
                            <input type="text" name="birthdate" id="birthdate" value="{{ old('birthdate', $client->birthdate ? $client->birthdate->format('d/m/Y') : '') }}" class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="DD/MM/AAAA">
                            @error('birthdate') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Profissional Favorito</label>
                            <select name="favorite_barber_id" class="input-neo w-full text-slate-900">
                                <option value="">Não Especificado (Atendimento com Qualquer Um)</option>
                                @foreach($barbers as $barber)
                                    <option value="{{ $barber->id }}" {{ old('favorite_barber_id', $client->favorite_barber_id) == $barber->id ? 'selected' : '' }}>{{ $barber->name }}</option>
                                @endforeach
                            </select>
                            @error('favorite_barber_id') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLUNA SECUNDÁRIA (1/3) -->
            <div class="space-y-6">
                <!-- Qualificação -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 space-y-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span class="material-symbols-outlined text-slate-400">history</span> Qualificação
                    </h3>
                    
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Último Serviço Realizado</label>
                        <input type="text" name="last_service_date" id="last_service_date" value="{{ old('last_service_date', $client->last_service_date ? $client->last_service_date->format('d/m/Y') : '') }}" class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="DD/MM/AAAA">
                        <p class="text-[11px] text-slate-400 mt-2 leading-tight">Data base utilizada para validar elegibilidade do cliente em sorteios.</p>
                        @error('last_service_date') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- LGPD -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
                        <span class="material-symbols-outlined text-slate-400">verified_user</span> Permissões (LGPD)
                    </h3>
                    
                    <div class="flex items-start gap-3 p-3 border {{ $client->lgpd_opt_in ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-white cursor-pointer' }} rounded-xl transition-colors" id="lgpd-container">
                        <div class="flex items-center h-5 mt-0.5">
                            <input type="hidden" name="lgpd_opt_in" id="lgpd_hidden" value="{{ $client->lgpd_opt_in ? '1' : '0' }}">
                            <div id="lgpd-box" class="w-5 h-5 rounded border {{ $client->lgpd_opt_in ? 'border-emerald-300 bg-emerald-500' : 'border-slate-300 bg-white' }} flex items-center justify-center transition-all">
                                <span id="lgpd-icon" class="material-symbols-outlined text-[14px] {{ $client->lgpd_opt_in ? 'text-white opacity-100' : 'text-transparent opacity-0' }} transition-all">check</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-bold {{ $client->lgpd_opt_in ? 'text-emerald-800' : 'text-slate-800' }} block transition-colors" id="lgpd-title">
                                Consentimento Opt-in (LGPD)
                                @if($client->lgpd_opt_in)
                                    <span class="inline-flex items-center gap-1 ml-2 px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full">
                                        <span class="material-symbols-outlined text-[12px]">verified</span> Ativo
                                    </span>
                                @endif
                            </span>
                            <span class="text-[11px] {{ $client->lgpd_opt_in ? 'text-emerald-600/80' : 'text-slate-500' }} leading-tight block mt-0.5" id="lgpd-subtitle">
                                Aceita receber notificações de sorteios, promoções e alertas de agendamento via WhatsApp ou SMS.
                                @if($client->lgpd_opt_in)
                                    <br><span class="font-medium text-emerald-700/80 mt-1 block">O consentimento não pode ser revogado por esta tela.</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Modal LGPD — inserido no body via JS para garantir z-index correto -->
                    <script>
                        // Cria o modal no body (evita conflito de z-index/overflow de containers)
                        (function() {
                            var modalHTML = '<div id="lgpd-modal" style="display:none;position:fixed;inset:0;z-index:99999;align-items:center;justify-content:center;background:rgba(15,23,42,0.6);">'
                                + '<div id="lgpd-modal-box" style="background:#fff;border-radius:16px;box-shadow:0 25px 60px rgba(0,0,0,0.3);padding:32px 28px;max-width:380px;width:calc(100% - 32px);position:relative;text-align:center;">'
                                + '<div style="width:52px;height:52px;border-radius:50%;background:#fef3c7;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">'
                                + '<span class="material-symbols-outlined" style="color:#d97706;font-size:28px;">verified_user</span>'
                                + '</div>'
                                + '<h3 style="font-size:18px;font-weight:700;color:#1e293b;margin:0 0 8px;">Consentimento LGPD</h3>'
                                + '<p id="lgpd-modal-msg" style="color:#64748b;font-size:14px;line-height:1.6;margin:0 0 24px;">Uma vez concedido, o consentimento LGPD <strong>não pode ser desmarcado</strong> por esta tela.</p>'
                                + '<button type="button" id="lgpd-modal-btn" style="width:100%;padding:12px;background:#10b981;color:#fff;font-weight:700;border:none;border-radius:10px;cursor:pointer;font-size:15px;">Entendi e Concordo</button>'
                                + '</div>'
                                + '</div>';
                            document.body.insertAdjacentHTML('beforeend', modalHTML);
                        })();

                        function openLgpdModal(mode) {
                            var modal = document.getElementById('lgpd-modal');
                            var msg   = document.getElementById('lgpd-modal-msg');
                            var btn   = document.getElementById('lgpd-modal-btn');

                            if (mode === 'confirm') {
                                // Abrindo para CONFIRMAR o consentimento
                                msg.innerHTML = 'Ao confirmar, você registra o <strong>consentimento LGPD</strong> deste cliente. Uma vez concedido, não poderá ser desmarcado por esta tela.';
                                btn.textContent = 'Entendi e Concordo';
                                btn.style.background = '#10b981';
                                btn.onclick = function() {
                                    confirmarLgpd();
                                    closeLgpdModal();
                                };
                            } else {
                                // Já está marcado — apenas informativo
                                msg.innerHTML = 'O consentimento LGPD <strong>já foi concedido</strong> e não pode ser desmarcado por esta tela.';
                                btn.textContent = 'Entendi';
                                btn.style.background = '#f59e0b';
                                btn.onclick = closeLgpdModal;
                            }

                            modal.style.display = 'flex';
                        }

                        function closeLgpdModal() {
                            document.getElementById('lgpd-modal').style.display = 'none';
                        }

                        function confirmarLgpd() {
                            var hidden    = document.getElementById('lgpd_hidden');
                            var container = document.getElementById('lgpd-container');
                            var box       = document.getElementById('lgpd-box');
                            var icon      = document.getElementById('lgpd-icon');

                            hidden.value = '1';

                            container.style.borderColor     = '#6ee7b7';
                            container.style.backgroundColor = 'rgba(236,253,245,0.5)';

                            box.style.borderColor     = '#6ee7b7';
                            box.style.backgroundColor = '#10b981';

                            icon.style.color   = '#ffffff';
                            icon.style.opacity = '1';
                        }

                        // Registrar clique no container LGPD
                        (function() {
                            var container = document.getElementById('lgpd-container');
                            var hidden    = document.getElementById('lgpd_hidden');

                            container.style.cursor = 'pointer';

                            container.addEventListener('click', function() {
                                if (hidden.value === '0') {
                                    // Desmarcado — abrir modal para confirmar
                                    openLgpdModal('confirm');
                                } else {
                                    // Já marcado — abrir modal informativo
                                    openLgpdModal('info');
                                }
                            });
                        })();
                    </script>
                </div>

                <!-- Ações -->
                <button type="submit" class="w-full px-6 py-4 bg-blue-600 text-white rounded-xl text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center justify-center gap-2 uppercase tracking-widest">
                    <span class="material-symbols-outlined text-[20px]">save</span>
                    Salvar Alterações
                </button>
            </div>
        </form>

        <!-- Container HTMX para Histórico (Carregamento Inicial Síncrono) -->
        <div class="mt-10 mb-8" id="history-wrapper">
             @include('clients.partials.history_table', ['history' => $history])
        </div>

        @if($communications->count() > 0)
        <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6 mt-6">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-4">
                <span class="material-symbols-outlined text-emerald-500">whatsapp</span> Comunicações Enviadas
            </h3>
            <div class="space-y-3 max-h-64 overflow-y-auto custom-scrollbar pr-2">
                @foreach($communications as $comm)
                    <div class="flex items-start gap-3 p-3 rounded-lg {{ $loop->first ? 'bg-emerald-50/50 border border-emerald-100' : 'bg-slate-50/50' }}">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fab fa-whatsapp text-[14px]"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-bold text-slate-700 font-mono">
                                    {{ $comm->raffle?->title ?? 'Sorteio' }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono whitespace-nowrap">
                                    {{ $comm->sent_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1 truncate">{{ $comm->message_sent }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Máscara de Telefone Dinâmica
        const phoneInput = document.getElementById('phone');
        
        function formatPhone(val) {
            let x = val.replace(/\D/g, '').match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
            return !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        }
        
        // Trigger inicial caso tenha vindo do backend
        if(phoneInput.value) {
            phoneInput.value = formatPhone(phoneInput.value);
        }

        phoneInput.addEventListener('input', function(e) {
            e.target.value = formatPhone(e.target.value);
        });

        // Máscara de CPF
        const cpfInput = document.getElementById('cpf');
        if (cpfInput) {
            function formatCpf(v) {
                v = v.replace(/\D/g, '').substring(0, 11);
                if (v.length > 9) return v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
                if (v.length > 6) return v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
                if (v.length > 3) return v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
                return v;
            }
            cpfInput.addEventListener('input', function(e) { e.target.value = formatCpf(e.target.value); });
            if (cpfInput.value) cpfInput.value = formatCpf(cpfInput.value);
        }

        // Máscara de Data Genérica
        function dateMask(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,2})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : x[1] + '/' + x[2] + (x[3] ? '/' + x[3] : '');
        }

        const birthdateInput = document.getElementById('birthdate');
        const lastServiceInput = document.getElementById('last_service_date');
        
        birthdateInput.addEventListener('input', dateMask);
        lastServiceInput.addEventListener('input', dateMask);

        // Feedback Visual para VIP
        const categorySelect = document.getElementById('category-select');
        const fidelityCard = document.getElementById('fidelity-card');

        function updateFidelityUI() {
            if (categorySelect.value === 'vip_monthly') {
                fidelityCard.classList.remove('border-slate-200', 'bg-white');
                fidelityCard.classList.add('border-emerald-200', 'bg-emerald-50/50');
                categorySelect.classList.add('border-emerald-300', 'focus:ring-emerald-500', 'focus:border-emerald-500');
            } else {
                fidelityCard.classList.remove('border-emerald-200', 'bg-emerald-50/50');
                fidelityCard.classList.add('border-slate-200', 'bg-white');
                categorySelect.classList.remove('border-emerald-300', 'focus:ring-emerald-500', 'focus:border-emerald-500');
            }
        }

        categorySelect.addEventListener('change', updateFidelityUI);
        
        // Disparar no load inicial para aplicar estilo
        updateFidelityUI();
        
        // Ao submeter form com datas BR, precisa ser convertido para YYYY-MM-DD
        document.querySelector('form').addEventListener('submit', function(e) {
            function convertDate(input) {
                if(input.value && input.value.length === 10) {
                    let parts = input.value.split('/');
                    if(parts.length === 3) {
                        input.value = parts[2] + '-' + parts[1] + '-' + parts[0];
                    }
                }
            }
            convertDate(birthdateInput);
            convertDate(lastServiceInput);
        });
    });
    </script>
    @endpush
</x-app-layout>
