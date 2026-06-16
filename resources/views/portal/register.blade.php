@extends('layouts.portal')
@section('title', 'Cadastro de Cliente')

@section('content')
<div class="min-h-[100vh] flex flex-col justify-center px-4 sm:px-6 lg:px-8 bg-[#0d0f0d] pt-28 md:pt-32 pb-12">
    <div class="max-w-md w-full mx-auto space-y-8 gold-border-gradient rounded-[24px] relative z-10 animate-reveal-up my-auto">
        <div class="bg-[#1f201e] p-8 sm:p-10 rounded-[23px]">
            <div class="text-center">
                <h2 class="mt-2 text-3xl font-headline text-[#F4F3EF]">
                    Bem-vindo(a) à Peregrinos
                </h2>
                <p class="mt-2 text-sm text-[#d0c5af]">
                    Preencha seus dados para se cadastrar e participar dos nossos sorteios!
                </p>
            </div>

            @if (session('success'))
                <div class="mt-4 bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-xl text-center font-mono text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('portal.register.submit') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div class="relative">
                        <label class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Nome Completo</label>
                        <input name="name" type="text" required class="w-full bg-transparent border border-[#d0c5af]/15 px-6 py-4 text-lg text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all rounded-xl placeholder:text-[#d0c5af]/20" placeholder="Ex: João da Silva">
                        @error('name') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="relative mt-6">
                        <label class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">WhatsApp</label>
                        <input id="phone" name="phone" type="text" required class="phone-mask w-full bg-transparent border border-[#d0c5af]/15 px-6 py-4 text-lg font-mono text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all rounded-xl placeholder:text-[#d0c5af]/20" placeholder="(XX) XXXXX-XXXX" value="{{ old('phone') }}">
                        @error('phone') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="relative mt-6">
                        <label class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">CPF <span class="text-red-400">*</span></label>
                        <input id="cpf" name="cpf" type="text" required inputmode="numeric" class="w-full bg-transparent border {{ $errors->has('cpf') ? 'border-red-500/60' : 'border-[#d0c5af]/15' }} px-6 py-4 text-lg font-mono text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all rounded-xl placeholder:text-[#d0c5af]/20" placeholder="000.000.000-00" value="{{ old('cpf') }}">
                        @error('cpf') <span class="text-red-400 text-xs mt-1 block font-mono">{{ $message }}</span> @enderror
                    </div>

                    <div class="relative mt-6">
                        <label class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Data de Nascimento (Opcional)</label>
                        <input name="birth_date" type="date" class="w-full bg-transparent border border-[#d0c5af]/15 px-6 py-4 text-lg text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all rounded-xl [color-scheme:dark]" value="{{ old('birth_date') }}">
                        @error('birth_date') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="relative mt-6">
                        <label class="absolute -top-3 left-4 px-2 bg-[#1f201e] text-[#f2ca50] font-mono text-[10px] tracking-[0.2em] uppercase">Profissional Favorito (Opcional)</label>
                        <select name="favorite_barber_id" class="w-full bg-[#1f201e] border border-[#d0c5af]/15 px-6 py-4 text-lg text-[#F4F3EF] focus:outline-none focus:border-[#f2ca50]/50 focus:shadow-[0_0_20px_rgba(242,202,80,0.1)] transition-all rounded-xl appearance-none">
                            <option value="">Qualquer Profissional</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#d0c5af]">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                        @error('favorite_barber_id') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-6">
                        <div class="flex items-start gap-3 group">
                            <div class="relative flex items-center pt-1">
                                <input type="checkbox" id="lgpd_consent" name="lgpd_consent" value="1" required class="peer appearance-none w-5 h-5 border-2 border-[#d0c5af]/30 rounded bg-transparent checked:bg-[#f2ca50] checked:border-[#f2ca50] transition-all cursor-pointer relative z-10">
                                <span class="material-symbols-outlined absolute text-[#6b5500] text-[14px] left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 mt-[2px] opacity-0 peer-checked:opacity-100 pointer-events-none z-0">check</span>
                            </div>
                            <label for="lgpd_consent" class="text-xs text-[#d0c5af] leading-relaxed group-hover:text-[#F4F3EF] transition-colors cursor-pointer">
                                <strong class="text-[#f2ca50]">Consentimento Opt-in:</strong> Aceito receber notificações de sorteios, promoções e alertas de agendamento via WhatsApp ou SMS, conforme a LGPD.
                            </label>
                        </div>
                        @error('lgpd_consent') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" id="submit-btn" disabled class="w-full mt-8 py-3.5 px-4 bg-slate-600 hover:bg-slate-500 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all uppercase tracking-widest relative overflow-hidden group disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            Finalizar Cadastro
                        </span>
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        // Máscara telefone
        var SPMaskBehavior = function (val) {
            return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
        },
        spOptions = {
            onKeyPress: function(val, e, field, options) {
                field.mask(SPMaskBehavior.apply({}, arguments), options);
            }
        };
        $('#phone').mask(SPMaskBehavior, spOptions);

        // Máscara CPF
        $('#cpf').mask('000.000.000-00', { reverse: false });

        // Habilitar botão submit somente quando LGPD marcado E CPF preenchido
        const lgpdCheckbox = document.getElementById('lgpd_consent');
        const submitBtn    = document.getElementById('submit-btn');
        const cpfInput     = document.getElementById('cpf');

        function updateSubmitBtn() {
            const cpfOk  = cpfInput.value.replace(/\D/g, '').length === 11;
            const lgpdOk = lgpdCheckbox.checked;
            submitBtn.disabled = !(cpfOk && lgpdOk);
            if (!submitBtn.disabled) {
                submitBtn.classList.remove('bg-slate-600', 'hover:bg-slate-500');
                submitBtn.classList.add('bg-[#f2ca50]', 'hover:bg-[#d4ae3b]', 'text-[#1c2434]');
            } else {
                submitBtn.classList.remove('bg-[#f2ca50]', 'hover:bg-[#d4ae3b]', 'text-[#1c2434]');
                submitBtn.classList.add('bg-slate-600', 'hover:bg-slate-500');
            }
        }

        lgpdCheckbox.addEventListener('change', updateSubmitBtn);
        cpfInput.addEventListener('input', updateSubmitBtn);

        // Estado inicial
        updateSubmitBtn();
    });
</script>
@endsection
