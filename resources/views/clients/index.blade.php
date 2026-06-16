<x-app-layout>
    @section('title', 'Gestão de Clientes')

    <div class="space-y-6 animate-reveal-up">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Clientes</h2>
                <p class="text-slate-500 mt-1 font-medium">Gestão do cadastro de clientes da barbearia.</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('modal-cadastro-link').classList.remove('hidden')" class="px-4 py-2.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-sm font-bold shadow-xs hover:bg-emerald-100 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">share</span>
                    Link
                </button>
                <a href="{{ route('clients.qrcode') }}" class="px-4 py-2.5 bg-slate-800 text-white border border-slate-700 rounded-lg text-sm font-bold shadow-xs hover:bg-slate-900 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">qr_code</span>
                    QR Code
                </a>
                <a href="{{ route('clients.create') }}" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-blue-700 active:scale-95 transition-all flex items-center gap-2 uppercase tracking-widest cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    Novo Cliente
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-blue-200 transition-colors">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Total Ativos</p>
                        <p class="text-3xl font-extrabold text-slate-900 font-mono mt-1">{{ number_format($stats['total']) }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">group</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-amber-200 transition-colors">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">VIP</p>
                        <p class="text-3xl font-extrabold text-amber-600 font-mono mt-1">{{ number_format($stats['vip']) }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">workspace_premium</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-emerald-200 transition-colors">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Regulares</p>
                        <p class="text-3xl font-extrabold text-emerald-600 font-mono mt-1">{{ number_format($stats['regular']) }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">person</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-rose-200 transition-colors">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Inativos</p>
                        <p class="text-3xl font-extrabold text-rose-600 font-mono mt-1">{{ number_format($stats['inactive']) }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">person_off</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros e Busca -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4">
            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                <!-- Filtros -->
                <div class="flex gap-2 flex-wrap">
                    @foreach(['active' => 'Ativos', 'inactive' => 'Inativos', 'vip' => 'VIP', 'regular' => 'Regulares'] as $key => $label)
                        <a href="{{ route('clients.index', ['filter' => $key]) }}"
                           class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-widest font-mono transition-all {{ ($filter ?? 'active') === $key ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Busca e Paginação -->
                <div class="flex gap-2 w-full sm:w-auto">
                    <div class="relative w-full sm:w-72">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" id="client-search" placeholder="Buscar por nome, CPF ou telefone..." value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none h-[42px]">
                    </div>
                    <select id="per-page-select" class="h-[42px] min-w-[130px] px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none font-medium cursor-pointer appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-10">
                        <option value="10" {{ ($perPage ?? 20) == 10 ? 'selected' : '' }}>10 / pág</option>
                        <option value="20" {{ ($perPage ?? 20) == 20 ? 'selected' : '' }}>20 / pág</option>
                        <option value="50" {{ ($perPage ?? 20) == 50 ? 'selected' : '' }}>50 / pág</option>
                        <option value="100" {{ ($perPage ?? 20) == 100 ? 'selected' : '' }}>100 / pág</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabela de Clientes -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="clients-table">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cliente</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Telefone</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Categoria</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">Cadastro</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="clients-tbody">
                        @forelse($clients as $client)
                            <tr class="hover:bg-slate-50/50 transition-colors group cursor-pointer" onclick="window.location.href='{{ route('clients.edit', $client) }}'" data-client-id="{{ $client->id }}">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full {{ $client->category === 'vip_monthly' ? 'bg-amber-50 text-amber-600 border-amber-200/50' : 'bg-blue-50 text-blue-600 border-blue-200/50' }} border flex items-center justify-center font-bold text-[10px] font-mono shrink-0">
                                            {{ strtoupper(substr($client->name, 0, 2)) }}
                                        </div>
                                        <span class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ $client->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-mono font-medium text-slate-600">{{ $client->formatted_phone }}</span>
                                        <a href="https://wa.me/55{{ preg_replace('/\D/', '', $client->phone) }}?text={{ urlencode('Olá ' . explode(' ', $client->name)[0] . ', aqui é da Barbearia Peregrinos...') }}" target="_blank" onclick="event.stopPropagation();" class="w-7 h-7 rounded bg-green-50 text-green-600 border border-green-200/50 flex items-center justify-center hover:bg-green-100 transition-all" title="Enviar WhatsApp">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    @if($client->category === 'vip_monthly')
                                        <span class="text-[9px] bg-amber-50 text-amber-700 font-bold px-2.5 py-0.5 rounded-full border border-amber-200 font-mono uppercase">Mensalista VIP</span>
                                    @else
                                        <span class="text-[9px] bg-slate-100 text-slate-600 font-bold px-2.5 py-0.5 rounded-full border border-slate-200 font-mono uppercase">Regular</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-[11px] font-mono font-medium text-slate-500">{{ $client->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5 transition-opacity" onclick="event.stopPropagation();">
                                        <button onclick="confirmRegisterConsumption({{ $client->id }}, '{{ addslashes($client->name) }}')" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200/50 flex items-center justify-center hover:bg-emerald-100 transition-all" title="Registrar Consumo Hoje">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                        </button>
                                        <a href="{{ route('clients.edit', $client) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-200/50 flex items-center justify-center hover:bg-blue-100 transition-all" title="Editar">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </a>
                                        <button onclick="confirmDelete({{ $client->id }}, '{{ addslashes($client->name) }}')" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 border border-rose-200/50 flex items-center justify-center hover:bg-rose-100 transition-all" title="Excluir">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <span class="material-symbols-outlined text-[48px] text-slate-300">person_off</span>
                                    <p class="text-slate-500 font-medium mt-2">Nenhum cliente encontrado.</p>
                                    <p class="text-[11px] text-slate-400 font-mono uppercase tracking-widest mt-1">Comece cadastrando seu primeiro cliente</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($clients->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $clients->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>



    <!-- Modal: Confirmar Exclusão (Dupla Confirmação) -->
    <div id="modal-client-delete" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-client-delete')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative animate-reveal-up">
                <div class="p-6 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center mx-auto">
                        <span class="material-symbols-outlined text-[32px]">warning</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Confirmar Exclusão</h3>
                    <p class="text-slate-500 text-sm">Tem certeza que deseja excluir o cliente <strong id="delete-client-name" class="text-slate-900"></strong>?</p>
                    <p class="text-[10px] font-bold text-rose-600 font-mono uppercase tracking-widest bg-rose-50 px-3 py-2 rounded-lg border border-rose-200">
                        Esta ação é irreversível. Todos os bilhetes de sorteio serão removidos.
                    </p>
                    <div class="flex justify-center gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-client-delete')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <form id="form-client-delete" method="POST" hx-boost="false">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-2.5 bg-rose-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-rose-700 active:scale-95 transition-all">Sim, Excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Confirmar Consumo -->
    <div id="modal-client-consumption" class="fixed inset-0 z-[100] hidden">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-client-consumption')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative animate-reveal-up">
                <div class="p-6 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center mx-auto">
                        <span class="material-symbols-outlined text-[32px]">check_circle</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Registrar Consumo</h3>
                    <p class="text-slate-500 text-sm">Deseja registrar um consumo <strong>HOJE</strong> para o cliente <strong id="consumption-client-name" class="text-slate-900"></strong>?</p>
                    <p class="text-[10px] font-bold text-emerald-600 font-mono uppercase tracking-widest bg-emerald-50 px-3 py-2 rounded-lg border border-emerald-200">
                        Isso habilitará o cliente para o sorteio deste mês.
                    </p>
                    <div class="flex justify-center gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-client-consumption')" class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-all">Cancelar</button>
                        <form id="form-client-consumption" method="POST" hx-boost="false">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-bold shadow-xs hover:bg-emerald-700 active:scale-95 transition-all">Sim, Registrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div id="flash-success" class="fixed bottom-6 right-6 z-[110] bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-bold flex items-center gap-2 animate-reveal-up">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            {{ session('success') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-success')?.remove(), 4000);</script>
    @endif

    @if(session('error'))
        <div id="flash-error" class="fixed bottom-6 right-6 z-[110] bg-rose-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-bold flex items-center gap-2 animate-reveal-up">
            <span class="material-symbols-outlined text-[18px]">error</span>
            {{ session('error') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-error')?.remove(), 4000);</script>
    @endif

    <!-- Modal Link de Cadastro -->
    <div id="modal-cadastro-link" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 animate-reveal-up mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600">link</span>
                    Compartilhar Link
                </h3>
                <button onclick="document.getElementById('modal-cadastro-link').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <p class="text-sm text-slate-600 mb-4">Envie o link abaixo para o cliente realizar o autocadastro:</p>

            <div class="relative mb-6">
                <input type="text" id="cadastro-url" readonly value="{{ route('portal.register') }}" 
                    class="w-full bg-slate-50 border border-slate-200 rounded-lg py-3 px-4 text-slate-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
                    onclick="this.select()"
                >
                <div class="absolute right-2 top-1/2 -translate-y-1/2 flex gap-1">
                    <button onclick="copiarLinkCadastro()" class="p-1.5 bg-white border border-slate-200 text-slate-500 rounded-md hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition-colors tooltip" title="Copiar Link">
                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                    </button>
                    <a href="{{ route('portal.register') }}" target="_blank" class="p-1.5 bg-white border border-slate-200 text-slate-500 rounded-md hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition-colors tooltip" title="Abrir em Nova Aba">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                <button onclick="document.getElementById('modal-cadastro-link').classList.add('hidden')" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-bold text-sm hover:bg-slate-200 transition-colors uppercase tracking-widest">
                    Fechar
                </button>
                <a href="https://wa.me/?text={{ urlencode('Olá! Faça seu cadastro na Barbearia Peregrinos e garanta seu bilhete para o nosso sorteio.' . PHP_EOL . PHP_EOL . 'Acesse o link abaixo:' . PHP_EOL . route('portal.register')) }}" target="_blank" class="px-4 py-2 bg-[#25D366] text-white rounded-lg font-bold text-sm hover:bg-[#128C7E] transition-colors flex items-center justify-center gap-2 uppercase tracking-widest shadow-xs">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>

    <script>
        function copiarLinkCadastro() {
            var input = document.getElementById("cadastro-url");
            input.select();
            input.setSelectionRange(0, 99999); // Para dispositivos mobile
            document.execCommand("copy");
            
            // Feedback visual rápido
            const btn = event.currentTarget;
            const icon = btn.querySelector('span');
            icon.innerText = 'check';
            btn.classList.add('text-emerald-600', 'border-emerald-200', 'bg-emerald-50');
            setTimeout(() => {
                icon.innerText = 'content_copy';
                btn.classList.remove('text-emerald-600', 'border-emerald-200', 'bg-emerald-50');
            }, 2000);
        }

        // Focar e marcar o input automaticamente ao abrir o modal
        document.querySelector('[onclick="document.getElementById(\'modal-cadastro-link\').classList.remove(\'hidden\')"]').addEventListener('click', function() {
            setTimeout(() => {
                const input = document.getElementById("cadastro-url");
                input.focus();
                input.select();
            }, 50);
        });
    </script>
    <script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = '';
    }

    function confirmDelete(id, name) {
        document.getElementById('delete-client-name').textContent = name;
        document.getElementById('form-client-delete').action = '/admin/clients/' + id;
        openModal('modal-client-delete');
    }

    function confirmRegisterConsumption(id, name) {
        document.getElementById('consumption-client-name').textContent = name;
        document.getElementById('form-client-consumption').action = '/admin/clients/' + id + '/register-consumption';
        openModal('modal-client-consumption');
    }

    // Client Search with Debounce (800ms)
    (function() {
        let timer = null;
        const searchInput = document.getElementById('client-search');
        if (!searchInput) return;

        // Focar no final do texto se houver pesquisa ativa
        if (searchInput.value.length > 0) {
            searchInput.focus();
            searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(function() {
                const query = searchInput.value.trim();
                const currentUrl = new URL(window.location.href);
                if (query.length > 0) {
                    currentUrl.searchParams.set('search', query);
                } else {
                    currentUrl.searchParams.delete('search');
                }
                // Reset to page 1 on new search
                currentUrl.searchParams.delete('page');
                window.location.href = currentUrl.toString();
            }, 800);
        });

        // Permitir busca imediata ao apertar Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(timer);
                const query = searchInput.value.trim();
                const currentUrl = new URL(window.location.href);
                if (query.length > 0) {
                    currentUrl.searchParams.set('search', query);
                } else {
                    currentUrl.searchParams.delete('search');
                }
                currentUrl.searchParams.delete('page');
                window.location.href = currentUrl.toString();
            }
        });

        // Per Page Select
        const perPageSelect = document.getElementById('per-page-select');
        if (perPageSelect) {
            perPageSelect.addEventListener('change', function() {
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('per_page', this.value);
                currentUrl.searchParams.delete('page'); // Reset to page 1
                window.location.href = currentUrl.toString();
            });
        }
    })();
    </script>
</x-app-layout>
