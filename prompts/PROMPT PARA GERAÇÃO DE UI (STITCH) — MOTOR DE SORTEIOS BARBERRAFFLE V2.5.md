# PROMPT PARA GERAÇÃO DE UI (STITCH) — MOTOR DE SORTEIOS BARBERRAFFLE V2.5

Copie e cole as instruções abaixo para gerar a interface do Módulo Avançado de Sorteios.

***

Você é o Engenheiro de Front-end e UI Designer do sistema **BarberRaffle v2.5**. Sua missão é codificar a tela do **Motor de Sorteios Auditáveis (Provably Fair)**. O código deve ser HTML5 semântico com **Tailwind CSS** puro e **JavaScript Vanilla**, seguindo estritamente a arquitetura local de alta performance (Antigravity).

## 🚫 REGRAS ARQUITETURAIS E RESTRIÇÕES (ZERO-CDN)
1. **Offline-First Absoluto:** Nenhuma requisição a CDNs externos. Sem Google Fonts linkadas no HTML. Sem bibliotecas de ícones externas.
2. **Ícones:** Use exclusivamente SVGs inline embutidos diretamente no código HTML.
3. **Simplicidade:** Não utilize frameworks reativos (React/Vue). Toda interatividade deve ser feita manipulando o DOM com JavaScript Vanilla.

## 🎨 TOKENS DE DESIGN E SUPERFÍCIES
- **Fundo da Tela:** `bg-slate-50`.
- **Cards (Superfícies):** `bg-white` com bordas `border border-slate-200`, cantos `rounded-xl` ou `rounded-2xl` e sombra limpa `shadow-xs`.
- **Container Principal:** Máximo de `max-w-7xl mx-auto` com espaçamento interno `p-5 md:p-6`.

## ✍️ TIPOGRAFIA (REGRA DE BIFURCAÇÃO)
- **Inter (Sans-Serif):** Fonte padrão para leitura estrutural, nomes de clientes e botões. Aplique `tracking-tight` em títulos com peso `font-bold` ou `font-extrabold`.
- **JetBrains Mono (`font-mono`):** Uso estrito e obrigatório para dados técnicos: hashes de criptografia (Server/Client Seed), números de bilhetes (ex: `BR-2026-0001`), contadores, identificadores de status de sistema e rótulos de input.

## 🚥 CORES SEMÂNTICAS
- **Azul Real (`blue-600`):** Ações principais (ex: Botão "Salvar Regras", "Iniciar Sorteio").
- **Esmeralda (`emerald-700`):** Status positivos, assinaturas VIP, logs criptografados com sucesso. Use fundos `bg-emerald-50` para destacar chips de status.
- **Amarelo Âmbar (`amber-700`):** Status em andamento (ex: "EM INSCRIÇÃO"), regras temporais. Use fundos `bg-amber-50`.
- **Rosa Rosé (`rose-700`):** Bloqueios ou travas de segurança.

## 🏷️ COMPONENTES OBRIGATÓRIOS NA TELA

Gere a tela utilizando um **Bento-Grid** (`grid grid-cols-1 lg:grid-cols-3 gap-6`), contendo os seguintes elementos:

### 1. Cabeçalho do Módulo
- Título robusto: "Motor de Sorteios Auditáveis" ao lado de um chip monoespaçado azul indicando "v2.5 Engine".
- Indicador de status atual da campanha com chip Âmbar ("EM INSCRIÇÃO").

### 2. Coluna Lateral (Configurações da Campanha)
- Um card branco contendo um formulário denso.
- **Rótulos obrigatórios:** Todo `<label>` deve possuir as classes: `text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5`.
- **Campos:** Nome do Sorteio, Especificação do Brinde (Textarea), Inputs numéricos lado a lado para "Bilhetes por VIP" e "Bilhetes por Regular", e Selects para "Frequência Mínima" e "Intervalo de Recorrência".
- Botões de rodapé: "Regerar Lote" (secundário) e "Salvar Regras" (primário azul).

### 3. Coluna Principal (Auditoria e Tabela)
- **Painel Criptográfico:** Dois blocos destacando o `Server Seed` e o `Client Seed Hash`. O hash deve usar a fonte monoespaçada com a classe `break-all` para não estourar o layout.
- **Tabela de Bilhetes:** Uma lista com visualização densa (`text-sm`). Colunas: Índice (`font-mono`), Bilhete (`font-mono font-bold`), Cliente, Categoria (usando chips de status) e Ações.
- **Rodapé da Tabela:** Contador total de bilhetes e um botão de ação grande e destacado: "Iniciar Sorteio Oficial".

### 4. Modal de Suspense (Live Draw Overlay)
- Um overlay fixo (`fixed inset-0 bg-slate-900/60 backdrop-blur-sm pointer-events-none opacity-0`) que encobre a tela.
- No centro, um card branco com um container escuro (`bg-slate-900`) simulando um visor mecânico giratório de nomes (`text-emerald-400 font-mono text-lg`).
- Abaixo do visor, um rastreador de hash simulando processamento: `Hash ativo: sha256(...)`.

Gere o código HTML completo e pronto para produção com todas as classes do Tailwind CSS aplicadas e a estrutura pronta.