<x-app-layout>
    @section('title', 'Novo Cliente')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex items-center gap-3">
            <a href="{{ route('clients.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center justify-center text-slate-500 hover:text-blue-600 hover:border-blue-200 transition-all">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ficha do Cliente</h2>
                <p class="text-slate-500 mt-1 font-medium">Cadastre um novo cliente no sistema.</p>
            </div>
        </div>

        <form action="{{ route('clients.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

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
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-neo w-full text-slate-900" placeholder="Ex: João da Silva">
                            @error('name') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Telefone Celular</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="(00) 00000-0000">
                            @error('phone') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">CPF <span class="text-rose-400">*</span></label>
                            <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" required class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="000.000.000-00">
                            @error('cpf') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Status do Cliente</label>
                            <select name="is_active" class="input-neo w-full text-slate-900 font-medium">
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Ativo</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inativo</option>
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
                                <option value="regular" {{ old('category') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="vip_monthly" {{ old('category') == 'vip_monthly' ? 'selected' : '' }}>Mensalista VIP</option>
                            </select>
                            @error('category') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Data de Nascimento</label>
                            <input type="text" name="birthdate" id="birthdate" value="{{ old('birthdate') ? \Carbon\Carbon::parse(old('birthdate'))->format('d/m/Y') : '' }}" class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="DD/MM/AAAA">
                            @error('birthdate') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Profissional Favorito</label>
                            <select name="favorite_barber_id" class="input-neo w-full text-slate-900">
                                <option value="">Não Especificado (Atendimento com Qualquer Um)</option>
                                @foreach($barbers as $barber)
                                    <option value="{{ $barber->id }}" {{ old('favorite_barber_id') == $barber->id ? 'selected' : '' }}>{{ $barber->name }}</option>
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
                        <input type="text" name="last_service_date" id="last_service_date" value="{{ old('last_service_date') ? \Carbon\Carbon::parse(old('last_service_date'))->format('d/m/Y') : '' }}" class="input-neo w-full font-mono text-slate-900 tracking-wider" placeholder="DD/MM/AAAA">
                        <p class="text-[11px] text-slate-400 mt-2 leading-tight">Data base utilizada para validar elegibilidade do cliente em sorteios.</p>
                        @error('last_service_date') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- LGPD -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-xs p-6">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
                        <span class="material-symbols-outlined text-slate-400">verified_user</span> Permissões (LGPD)
                    </h3>
                    
                    <label class="flex items-start gap-3 cursor-pointer group">
                        <div class="relative flex items-start mt-0.5">
                            <input type="checkbox" name="lgpd_opt_in" value="1" {{ old('lgpd_opt_in') ? 'checked' : '' }} class="w-5 h-5 rounded border-slate-300 text-emerald-600 shadow-xs focus:ring-emerald-500 transition-all cursor-pointer">
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-bold text-slate-800 block group-hover:text-emerald-700 transition-colors">Consentimento Opt-in</span>
                            <span class="text-[11px] text-slate-500 leading-tight block mt-0.5">Aceita receber notificações de sorteios, promoções e alertas de agendamento via WhatsApp ou SMS.</span>
                        </div>
                    </label>
                </div>

                <!-- Ações -->
                <button type="submit" class="w-full px-6 py-4 bg-blue-600 text-white rounded-xl text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center justify-center gap-2 uppercase tracking-widest">
                    <span class="material-symbols-outlined text-[20px]">save</span>
                    Salvar Ficha do Cliente
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Máscara de Telefone Dinâmica
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });

        // Máscara de CPF
        const cpfInput = document.getElementById('cpf');
        cpfInput.addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '').substring(0, 11);
            if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            e.target.value = v;
        });
        // Preencher máscara no valor inicial (old())
        if (cpfInput.value) cpfInput.dispatchEvent(new Event('input'));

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
        
        // Disparar no load inicial para aplicar estilo caso já esteja selecionado via old()
        updateFidelityUI();
        
        // Ao submeter form com datas BR, precisa ser convertido para YYYY-MM-DD ou validado no Laravel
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
