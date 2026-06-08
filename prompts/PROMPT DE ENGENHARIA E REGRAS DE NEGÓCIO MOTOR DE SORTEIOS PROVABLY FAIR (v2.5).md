# 🚀 PROMPT DE ENGENHARIA E REGRAS DE NEGÓCIO: MOTOR DE SORTEIOS PROVABLY FAIR (v2.5)

**Contexto:** O Módulo de Sorteios (BarberRaffle v2.5) foi reestruturado para ser um sistema paramétrico e provadamente justo (*Provably Fair*). A arquitetura rígida foi substituída por regras dinâmicas e geração determinística de resultados, garantindo transparência criptográfica em um ambiente local (Zero-CDN, Single-Tenant).

---

## 🏗️ 1. NOVA ARQUITETURA E REGRAS DE NEGÓCIO EXPANDIDAS

### 1.1 Parametrização Dinâmica (Configurações da Campanha)
O administrador deve ser capaz de configurar cada sorteio de forma isolada, definindo:
* **Matriz de Pesos Flexível:** Quantidade customizada de bilhetes gerados por categoria de cliente (ex: Mensalista VIP = `X` bilhetes, Regular = `Y` bilhetes).
* **Filtros de Qualificação Temporais:** Exigência de que o cliente tenha realizado um serviço nos últimos `N` dias (ex: 30, 45 dias) para ser qualificado.
* **Bloqueio de Ganhadores Recentes (Cooldown):** Regra para evitar vitórias consecutivas. Define-se um intervalo em meses (ex: `M` meses) durante o qual um ganhador recente é ignorado no sorteio atual.

### 1.2 Motor Criptográfico de Auditoria (Provably Fair)
O sistema deve garantir transparência matemática para evitar manipulações de banco de dados:
1.  **Server Seed:** Uma string criptográfica gerada localmente no início da campanha (`bin2hex(random_bytes(32))`).
2.  **Client Seed Hash:** Uma string gerada no fechamento do sorteio, composta pela concatenação ordenada dos IDs de bilhetes qualificados e IDs de clientes ativos.
3.  **Final Audit Hash:** O hash definitivo gerado no encerramento: `sha256(server_seed + client_seed_hash)`. Ele deve ser exibido **antes** da execução visual do sorteio.
4.  **Cálculo Determinístico:** O `final_audit_hash` é convertido numericamente para determinar a posição do bilhete vencedor na tabela ordenada. O cálculo deve ser replicável para auditorias externas.

---

## 🗄️ 2. ESTRUTURA DE BANCO DE DADOS (MODELAGEM)

### 2.1 Tabela de Campanhas (`draw_campaigns`)
* **Campos de Identificação:** `title`, `prize_description`.
* **Parâmetros Configuráveis:** `tickets_vip` (default: 3), `tickets_regular` (default: 1), `qualification_days_limit`, `winner_cooldown_months`.
* **Estado e Criptografia:** `status` (draft, active, closed, drawn), `server_seed` (string 64), `client_seed_hash` (string 64), `final_audit_hash` (string 64).
* **Relacionamentos (Vencedor):** `winner_client_id`, `winning_ticket_id`.

### 2.2 Tabela de Bilhetes (`draw_tickets`)
* **Campos Relacionais:** `draw_campaign_id`, `client_id`.
* **Campos do Bilhete:** `ticket_number` (ex: BR-2026-0001, tipo string e unique), `index_position` (ordenação matemática para auditoria), `is_valid_for_draw` (boolean).

### 2.3 Ledger de Auditoria (`draw_audit_logs`)
* **Campos de Registro:** `draw_campaign_id`, `action_event` (ex: TICKETS_GENERATED, SEED_LOCKED), `payload_snapshot` (JSON do estado), `integrity_hash` (sha256 sequencial).

---

## ⚙️ 3. LÓGICA DE BACKEND (REQUIREMENTS PARA LARAVEL)

* **Geração de Lote:** O serviço deve calcular a matriz de bilhetes respeitando os filtros temporais (ex: cliente teve serviço nos últimos 45 dias) e o *cooldown* de ganhadores.
* **Bloqueio e Seed:** No fechamento da campanha, o `client_seed_hash` deve ser travado. Qualquer alteração em bilhetes ou clientes deve impedir a execução se os hashes não baterem.
* **O Sorteio (A Matemática):** Converta os primeiros caracteres do `final_audit_hash` em decimal e utilize o módulo `%` pelo número total de bilhetes válidos para encontrar o índice (posição na matriz `index_position`).

---

## 🎨 4. DIRETRIZES DE UI/UX (FRONT-END REQUIREMENTS)

### 4.1 Estrutura Visual (Obrigatório)
* **Bento-Grid:** Layout em blocos modulares (`grid-cols-1 lg:grid-cols-3`).
* **Tipografia Híbrida:** *Inter* para os formulários/leituras. *JetBrains Mono* obrigatoriamente para: Hashes (Seeds), IDs de bilhetes e quantidades.
* **Formulários de Alta Densidade:** Todos os `labels` devem possuir letras garrafais técnicas: `<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">`.

### 4.2 Componentes da Interface Administrativa
1.  **Formulário de Configuração (Esquerda):** Inputs para título, brinde, pesos de VIP/Regular e os selects paramétricos (Dias de qualificação e Cooldown de ganhador). Botão azul "Salvar Regras" e botão neutro "Regerar Lote".
2.  **Painel Criptográfico (Direita - Topo):** Exibição do `Server Seed` e do `Client Seed Hash` com tags de "Assinado" ou "Aguardando Fechamento".
3.  **Tabela de Auditoria (Direita - Fundo):** Tabela em miniatura exibindo `index_position`, número do bilhete (`font-mono`), nome do cliente e categoria (com *chips* visuais coloridos).

### 4.3 Experiência do "Live Draw" (Sorteio Interativo)
* Ao clicar em "Iniciar Sorteio Oficial", um **overlay** escuro deve bloquear toda a tela (`pointer-events-none`).
* No centro, um modal exibe um **carrossel animado (suspense)** que roda em alta velocidade (~60fps em JS Vanilla) por exatamente 5 segundos.
* O rodapé do modal exibe uma simulação de "varredura de hash".
* Ao final dos 5 segundos, o resultado (calculado silenciosamente no backend pelo *Provably Fair*) é injetado na tela com o nome e bilhete campeão.

---

## 🎯 5. OBJETIVO DO DESENVOLVEDOR (OUTPUT ESPERADO)
Ao executar este prompt, o engenheiro (ou IA) deverá gerar:
1. As especificações de Migrations e Lógica (*Backend*).
2. O código HTML5/Tailwind do painel administrativo (configuração + auditoria).
3. O script JS Vanilla para a trava interativa e o efeito visual do carrossel do Live Draw.