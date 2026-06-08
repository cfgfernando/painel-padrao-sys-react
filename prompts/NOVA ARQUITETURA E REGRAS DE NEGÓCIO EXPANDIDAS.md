Para elevar o **Módulo de Sorteios** ao nível máximo de maturidade corporativa, auditabilidade e flexibilidade paramétrica, a arquitetura do motor de sorteios foi reestruturada. O sistema deixa de ter regras rígidas fixas em código (*hardcoded*) e passa a operar como um **Motor de Sorteios Provadamente Justo (Provably Fair)** com parametrização dinâmica de regras e rastreabilidade criptográfica completa e imutável.

Abaixo está a especificação técnica detalhada, a modelagem de dados e os componentes de interface necessários para a implementação desse módulo avançado na infraestrutura local do ecossistema.

---

## 1. NOVA ARQUITETURA E REGRAS DE NEGÓCIO EXPANDIDAS

### 1.1 Parametrização Dinâmica (Configurações da Campanha)

Em vez de regras estáticas, o administrador pode parametrizar cada sorteio de forma individual através dos seguintes critérios:

* **Matriz de Pesos Flexível:** Definição customizada da quantidade de bilhetes gerados por categoria de cliente (ex: Mensalista VIP = `X` bilhetes, Regular = `Y` bilhetes, adicionando suporte para novas categorias como Clientes Corporativos ou Promocionais).
* **Filtros de Qualificação Temporais:** Parâmetro para exigir que o cliente tenha realizado pelo menos um serviço nos últimos `N` dias para estar qualificado a receber bilhetes automáticos.
* **Bloqueio de Ganhadores Recentes (Garantia de Rotatividade):** Opção para definir um intervalo de exclusão em meses (ex: se um cliente ganhou um sorteio nos últimos 3 meses, o motor pode ignorá-lo ou reduzir seus bilhetes para garantir que o prêmio circule entre a base).

### 1.2 Motor Criptográfico de Auditoria (Provably Fair)

Para garantir que o sorteio local não sofra manipulação ou favoritismo de banco de dados, o algoritmo adota um sistema de transparência matemática:

1. **Geração do Server Seed:** Uma string aleatória e criptográfica de alta entropia gerada localmente pelo servidor no início da campanha (`bin2hex(random_bytes(32))`).
2. **Geração do Client Seed Público:** Uma string imutável composta pela concatenação ordenada de todos os IDs de bilhetes qualificados e IDs de clientes ativos no momento exato do fechamento do sorteio.
3. **Hash de Transparência:** No encerramento das inscrições, o sistema gera um hash unificado: `sha256(server_seed + client_seed)`. Este hash é publicado **antes** do sorteio rodar.
4. **Cálculo Determinístico do Vencedor:** O hash gerado é convertido em um valor numérico inteiro indexado que aponta exatamente para a posição do bilhete vencedor na tabela ordenada. Qualquer auditor externo pode replicar o cálculo usando a lista pública de bilhetes e as sementes fornecidas para comprovar que o resultado é matematicamente exato e livre de adulterações.

---

## 2. ARQUITETURA DE BANCO DE DADOS (LARAVEL 12 MIGRATIONS)

Estas estruturas de tabelas garantem a imutabilidade dos dados históricos e o isolamento paramétrico de cada campanha promocional.

### 2.1 Tabela de Campanhas de Sorteio (`draw_campaigns`)

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('draw_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('prize_description');
            
            // Parâmetros de Configuração Reconfiguráveis por Campanha
            $table->unsignedInteger('tickets_vip')->default(3);
            $table->unsignedInteger('tickets_regular')->default(1);
            $table->unsignedInteger('qualification_days_limit')->nullable(); // Ex: Só quem cortou nos últimos 30 dias
            $table->unsignedInteger('winner_cooldown_months')->default(0);   // Evitar repetição de ganhador
            
            // Dados de Estado e Auditoria Criptográfica
            $table->enum('status', ['draft', 'active', 'closed', 'drawn']).md->default('draft');
            $table->string('server_seed', 64)->nullable();
            $table->string('client_seed_hash', 64)->nullable();
            $table->string('final_audit_hash', 64)->nullable();
            
            // Relacionamento com o Vencedor
            $table->foreignId('winner_client_id')->nullable()->constrained('clients');
            $table->foreignId('winning_ticket_id')->nullable()->constrained('draw_tickets');
            
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('drawn_at')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Rastreabilidade mesmo se deletado logicamente
        });
    }

    public function down(): void {
        Schema::dropIfExists('draw_campaigns');
    }
};

```

### 2.2 Tabela de Bilhetes Emitidos (`draw_tickets`)

```php
Schema::create('draw_tickets', function (Blueprint $table) {
    $table->id();
    $table->foreignId('draw_campaign_id')->constrained('draw_campaigns')->onDelete('cascade');
    $table->foreignId('client_id')->constrained('clients');
    $table->string('ticket_number', 12)->unique(); // Ex: BR-2026-0001 em JetBrains Mono
    $table->unsignedInteger('index_position');    // Posição na matriz sequencial ordenada para auditoria
    $table->boolean('is_valid_for_draw')->default(true);
    $table->timestamps();
    
    $table->index(['draw_campaign_id', 'index_position']);
});

```

---

## 3. RELATÓRIO DE AUDITORIA INTERNA E LOG DE ESTADOS

Cada alteração estrutural na campanha ou disparo no motor dispara um evento de gravação no livro de registros (*ledger*) da instância local. Se um bilhete for regenerado, o log documenta a invalidação do lote antigo e a sequência numérica do lote novo, impedindo a injeção artificial de números concorrentes fantasmas.

### Tabela de Auditoria Imutável (`draw_audit_logs`)

```php
Schema::create('draw_audit_logs', function (Blueprint $blueprint) {
    $blueprint->id();
    $blueprint->foreignId('draw_campaign_id')->constrained('draw_campaigns');
    $blueprint->string('action_event'); // e.g., 'TICKETS_GENERATED', 'SEED_LOCKED', 'DRAW_EXECUTED'
    $blueprint->json('payload_snapshot'); // Estado das variáveis e contadores no momento da ação
    $blueprint->string('integrity_hash', 64); // sha256 do registro atual + hash do registro anterior
    $blueprint->timestamp('created_at')->useCurrent();
});

```

---

## 4. INTERFACE ADMINISTRATIVA COMPLETA DE ALTA DENSIDADE (STITCH CODE)

O template HTML5 a seguir foi projetado em total conformidade com as diretrizes do nosso Design System Local. Ele agrupa a tela de parametrização avançada, a tabela de auditoria de bilhetes em tempo real e o painel de integridade de dados criptográficos em uma grade Bento balanceada.

```html
<div class="min-h-screen bg-slate-50 p-5 md:p-6 text-slate-700 font-sans tracking-normal">
  <div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-5 gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
          Motor de Sorteios Auditáveis
          <span class="text-[10px] bg-blue-50 text-blue-600 font-bold px-2 py-0.5 rounded border border-blue-200 font-mono uppercase tracking-widest">v2.5 Engine</span>
        </h1>
        <p class="text-sm text-slate-500 mt-1">Configure parâmetros de elegibilidade, verifique a integridade das sementes criptográficas e execute sorteios provadamente justos.</p>
      </div>
      
      <div class="flex items-center gap-3">
        <div class="bg-white border border-slate-200 p-3 rounded-xl shadow-xs flex items-center gap-4">
          <div class="text-right">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block">Status da Campanha</span>
            <span class="text-xs text-amber-700 font-bold bg-amber-50 px-2 py-0.5 border border-amber-200 rounded font-mono mt-0.5 inline-block">EM INSCRIÇÃO</span>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      
      <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-5 lg:col-span-1 flex flex-col justify-between">
        <div>
          <div class="border-b border-slate-100 pb-3 mb-4">
            <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
              Parâmetros de Elegibilidade
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Defina pesos matemáticos e regras de corte.</p>
          </div>
          
          <form id="form-draw-parameters" class="space-y-4">
            <div>
              <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Nome do Sorteio</label>
              <input type="text" value="Sorteio Especial Dia dos Pais 2026" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 font-medium transition-colors" />
            </div>

            <div>
              <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Especificação do Brinde</label>
              <textarea rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 transition-colors resize-none">Kit Cerveja Artesanal de Araucária + Pomada Matte Premium + Óleo Hidratante para Barba</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
              <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Bilhetes por VIP</label>
                <div class="relative flex items-center">
                  <input type="number" min="1" max="10" value="3" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 font-mono focus:outline-none focus:border-blue-600 text-center" />
                </div>
              </div>
              <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Bilhetes por Regular</label>
                <div class="relative flex items-center">
                  <input type="number" min="1" max="10" value="1" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 font-mono focus:outline-none focus:border-blue-600 text-center" />
                </div>
              </div>
            </div>

            <div class="space-y-3 pt-2">
              <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Frequência Mínima (Dias)</label>
                <select class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 transition-colors">
                  <option value="0">Qualificar todos os ativos (Sem restrição)</option>
                  <option value="30">Serviço realizado nos últimos 30 dias</option>
                  <option value="45" selected>Serviço realizado nos últimos 45 dias</option>
                </select>
              </div>

              <div>
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">Intervalo de Recorrência do Ganhador</label>
                <select class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 transition-colors">
                  <option value="0">Permitir vitórias consecutivas</option>
                  <option value="2">Bloquear ganhadores dos últimos 2 meses</option>
                  <option value="3" selected>Bloquear ganhadores dos últimos 3 meses</option>
                </select>
              </div>
            </div>
          </form>
        </div>

        <div class="pt-6 border-t border-slate-100 mt-6 flex gap-3">
          <button type="button" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm py-2.5 px-4 rounded-lg transition-colors cursor-pointer flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
            Regerar Lote
          </button>
          <button type="button" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm py-2.5 px-4 rounded-lg transition-colors cursor-pointer shadow-xs flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Salvar Regras
          </button>
        </div>
      </div>

      <div class="lg:col-span-2 space-y-6">
        
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-5">
          <div class="border-b border-slate-100 pb-3 mb-4 flex items-center justify-between">
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
                Chaves de Integridade Local
              </h2>
              <p class="text-xs text-slate-500 mt-0.5">Garantia matemática contra manipulações de resultados.</p>
            </div>
            <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded border border-emerald-200 font-mono">ASSINADO</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-1">
              <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest font-mono block">Server Seed (Criptográfico Local)</span>
              <span class="text-xs font-mono text-slate-900 break-all select-all block py-1 font-semibold">a8f7e2d93c4b5a6e7f8d9c0b1a2f3e4d5c6b7a8e9f0a1b2c3d4e5f6a7b8c9d0e</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-1">
              <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest font-mono block">Client Seed Hash (Matriz de Participantes)</span>
              <span class="text-xs font-mono text-slate-900 break-all select-all block py-1 font-semibold">5e6f7a8b9c0d1e2f3a4b5c6d7e8f9a0b1c2d3e4f5a6b7c8d9e0f1a2b3c4d5e6f</span>
            </div>
          </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-5">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-3 mb-4 gap-2">
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
                Razão Geral de Bilhetes Emitidos
              </h2>
              <p class="text-xs text-slate-500 mt-0.5">Lista completa ordenada de bilhetes válidos aptos para indexação.</p>
            </div>
            
            <div class="relative">
              <input type="text" placeholder="Filtrar por nome ou bilhete..." class="bg-slate-50 border border-slate-200 rounded-lg pl-8 pr-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-blue-600 font-medium transition-colors w-full sm:w-56" />
              <div class="absolute left-2.5 top-2 text-slate-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              </div>
            </div>
          </div>

          <div class="overflow-x-auto max-h-64 scrollbar-thin">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono">
                  <th class="py-2.5 px-3">Índice</th>
                  <th class="py-2.5 px-3">Bilhete</th>
                  <th class="py-2.5 px-3">Cliente</th>
                  <th class="py-2.5 px-3">Categoria</th>
                  <th class="py-2.5 px-3 text-right">Ações</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-sm">
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="py-2 px-3 font-mono text-xs text-slate-400">0000</td>
                  <td class="py-2 px-3 font-mono text-xs text-slate-900 font-bold tracking-tight">BR-2026-0001</td>
                  <td class="py-2 px-3 font-medium text-slate-800">Carlos Fernando Gomes</td>
                  <td class="py-2 px-3">
                    <span class="text-[9px] bg-emerald-50 text-emerald-700 font-bold px-1.5 py-0.5 rounded border border-emerald-200 font-mono">MENSALISTA VIP</span>
                  </td>
                  <td class="py-2 px-3 text-right">
                    <button type="button" class="text-blue-600 hover:text-blue-800 text-xs font-semibold cursor-pointer">Histórico</button>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="py-2 px-3 font-mono text-xs text-slate-400">0001</td>
                  <td class="py-2 px-3 font-mono text-xs text-slate-900 font-bold tracking-tight">BR-2026-0002</td>
                  <td class="py-2 px-3 font-medium text-slate-800">Carlos Fernando Gomes</td>
                  <td class="py-2 px-3">
                    <span class="text-[9px] bg-emerald-50 text-emerald-700 font-bold px-1.5 py-0.5 rounded border border-emerald-200 font-mono">MENSALISTA VIP</span>
                  </td>
                  <td class="py-2 px-3 text-right">
                    <button type="button" class="text-blue-600 hover:text-blue-800 text-xs font-semibold cursor-pointer">Histórico</button>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/80 transition-colors">
                  <td class="py-2 px-3 font-mono text-xs text-slate-400">0002</td>
                  <td class="py-2 px-3 font-mono text-xs text-slate-900 font-bold tracking-tight">BR-2026-0003</td>
                  <td class="py-2 px-3 font-medium text-slate-800">Rodrigo Alencar Silva</td>
                  <td class="py-2 px-3">
                    <span class="text-[9px] bg-slate-100 text-slate-600 font-bold px-1.5 py-0.5 rounded border border-slate-200 font-mono">REGULAR</span>
                  </td>
                  <td class="py-2 px-3 text-right">
                    <button type="button" class="text-blue-600 hover:text-blue-800 text-xs font-semibold cursor-pointer">Histórico</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
            <div class="text-xs text-slate-400 font-mono">Total de Cupons Elegíveis: <span class="font-bold text-slate-700">142</span></div>
            <button id="btn-trigger-draw" type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg cursor-pointer flex items-center gap-2 tracking-wide">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z"/></svg>
              Iniciar Sorteio Oficial
            </button>
          </div>

        </div>

      </div>
    </div>

  </div>
</div>

<div id="draw-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
  <div class="bg-white border border-slate-200 rounded-2xl p-6 md:p-8 max-w-md w-full mx-4 shadow-2xl text-center space-y-6 transform scale-95 transition-transform duration-300">
    
    <div>
      <span class="text-[10px] bg-blue-50 text-blue-600 font-bold px-2 py-0.5 rounded border border-blue-200 font-mono uppercase tracking-widest animate-pulse">Processamento Determinístico</span>
      <h3 class="text-xl font-extrabold text-slate-900 tracking-tight mt-2">Apuração do Bilhete Campeão</h3>
      <p class="text-xs text-slate-500 mt-1">Varrendo a matriz indexada de bilhetes ativos através do algoritmo.</p>
    </div>

    <div class="bg-slate-900 rounded-xl p-6 border border-slate-800 relative overflow-hidden h-20 flex items-center justify-center">
      <div id="carrousel-name-display" class="text-emerald-400 font-mono font-bold text-lg tracking-wide uppercase">
        Buscando...
      </div>
      <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-b from-emerald-500/20 to-transparent"></div>
      <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-t from-emerald-500/20 to-transparent"></div>
    </div>

    <div class="text-[10px] font-mono text-slate-400 break-all bg-slate-50 border border-slate-200 p-2 rounded-lg">
      Hash ativo: <span id="live-hash-tracker">sha256(seed_lock...)</span>
    </div>
  </div>
</div>

```

---

## 5. LÓGICA DE EXECUÇÃO INTERATIVA E SEGURANÇA (JS VANILLA)

Este código gerencia o suspense do carrossel visual, bloqueia a interface administrativa contra concorrência e gera a exibição do clímax sem o efeito indesejado de *flicker*.

```javascript
$(document).ready(function () {
    const $btnTrigger = $('#btn-trigger-draw');
    const $overlay = $('#draw-overlay');
    const $carrousel = $('#carrousel-name-display');
    const $hashTracker = $('#live-hash-tracker');

    // Simulação do pool local extraído da listagem estável de bilhetes
    const participantesMock = [
        "Carlos F. Gomes (BR-2026-0001)",
        "Carlos F. Gomes (BR-2026-0002)",
        "Rodrigo A. Silva (BR-2026-0003)",
        "Marcos J. Oliveira (BR-2026-0004)",
        "Lucas H. Santos (BR-2026-0005)",
        "André M. Souza (BR-2026-0006)"
    ];

    $btnTrigger.on('click', function () {
        // 1. Ativa Trava de Segurança Funcional (Anti-Interferência)
        $overlay.removeClass('opacity-0 pointer-events-none').addClass('opacity-100');
        $overlay.find('.transform').removeClass('scale-95').addClass('scale-100');

        let duration = 5000; // 5 segundos de suspense estritos
        let intervalTime = 60; // Ciclo rápido de alternância (cerca de 60fps)
        let elapsedTime = 0;

        // 2. Executa Carrossel de Suspense Dinâmico
        const loop = setInterval(() => {
            const randomIndex = Math.floor(Math.random() * participantesMock.length);
            $carrousel.text(participantesMock[randomIndex]);
            
            // Simula mudança de fragmento de hash em tempo real no rodapé do modal
            $hashTracker.text('sha256(...' + Math.random().toString(16).substring(2, 10) + ')');
            
            elapsedTime += intervalTime;
            if (elapsedTime >= duration) {
                clearInterval(loop);
                executeClimax();
            }
        }, intervalTime);
    });

    function executeClimax() {
        // Resultado final imutável (Simulando o retorno indexado do backend)
        const vencedorNome = "Carlos Fernando Gomes";
        const vencedorBilhete = "BR-2026-0001";
        
        $carrousel.removeClass('text-emerald-400').addClass('text-blue-500 font-extrabold animate-bounce');
        $carrousel.html(`✓ WINNER: ${vencedorBilhete}`);

        // Substitui o conteúdo do modal interno com o layout estruturado de Ganhador
        setTimeout(() => {
            alert(`Sorteio Finalizado com Sucesso!\nContemplado: ${vencedorNome}\nBilhete: ${vencedorBilhete}`);
            // Remove o overlay e restabelece a árvore de ponteiros do DOM
            $overlay.addClass('opacity-0 pointer-events-none').removeClass('opacity-100');
        }, 500);
    }
});

```

Este conjunto de implementações torna o motor robusto o suficiente para resistir a auditorias e contestações, entregando conformidade com o Design System "Antigravity".