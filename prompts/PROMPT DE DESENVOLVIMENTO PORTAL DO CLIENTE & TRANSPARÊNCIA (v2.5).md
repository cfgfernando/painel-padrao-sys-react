# 🚀 PROMPT DE DESENVOLVIMENTO: PORTAL DO CLIENTE & TRANSPARÊNCIA (v2.5)

**Ambiente Alvo:** Antigravity Core (Local Single-Tenant / Zero-CDN)
**Stack Obrigatória:** HTML5 Semântico, Tailwind CSS, JavaScript Vanilla.
**Foco UX/UI:** Mobile-First, Totalmente Responsivo (Mobile, Tablet, Desktop), Alta Conversão e Transparência.

---

## 🤖 1. CONTEXTO E PAPEL DO AGENTE
Você é um UX/UI Designer e Engenheiro de Front-end Sênior desenvolvendo o **Portal do Cliente** do ecossistema BarberRaffle v2.5. Este é o ambiente de "vitrine pública" e auditoria da barbearia. 
A interface deve ser extremamente polida, transmitir confiança (auditoria de sorteios), requinte (serviços/produtos) e carregar instantaneamente em qualquer dispositivo.

### 🚫 Restrições de Arquitetura (Obrigatório)
- **Zero-CDN:** Nenhuma requisição externa. Use SVGs inline para todos os ícones.
- **Responsividade Absoluta:** O layout deve nascer no Mobile (telas pequenas) e expandir fluidamente para Tablet (`md:`) e Desktop (`lg:`, `xl:`), garantindo áreas de toque (touch targets) 
confortáveis de no mínimo `44px` no mobile.
- **Single-Tenant:** O código será servido pela instância isolada da barbearia. 

---

## 🎨 2. DESIGN TOKENS E DIRETRIZES VISUAIS (ANTIGRAVITY)

### Superfícies e Layout Fluid:
- **Fundo Global:** `bg-slate-50` (Reduz fadiga em telas brilhantes de celular).
- **Cards (Bento-Grid):** Superfícies em `bg-white`, com bordas `border border-slate-200`, cantos `rounded-2xl` e sombreamento `shadow-xs`.
- **Containers:** Use `w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` para garantir margens seguras em todas as telas.

### Tipografia Bifurcada Rigorosa:
- **Inter (Sans-Serif):** Textos institucionais, nomes de serviços, perfis de barbeiros e botões. Títulos principais devem usar `font-extrabold tracking-tight` para um ar moderno.
- **JetBrains Mono (`font-mono`):** Uso estrito para a "camada técnica" da barbearia: Preços (`R$ 55,00`), durações de serviço (`45 min`), quantidades de produtos, números de bilhetes de sorteio, 
máscaras de telefone e os hashes de auditoria criptográfica.

### Paleta Semântica e Acentos:
- **Azul Real (`blue-600`):** CTAs principais de conversão (Agendar Horário, Consultar Bilhetes).
- **Esmeralda (`emerald-700`):** Produto "Disponível", Sorteio "Concluído" (Validação).
- **Âmbar (`amber-700`):** "Últimas Unidades" no estoque, Sorteio "Em Andamento".
- **Rosa Rosé (`rose-700`):** Produto "Esgotado".

---

## 📱 3. ESTRUTURA DO PORTAL (MÓDULOS E UX/UI)

O Portal deve ser renderizado como uma **Single Page Application (SPA) simulada** ou com navegação por âncoras suaves (`scroll-smooth`), contendo os seguintes blocos:

### Módulo 1: Hero Section & Institucional (A Primeira Impressão)
- **Mobile:** Imagem/SVG de destaque condensada, título impactante (ex: "Tradição, Estilo e Recompensas"), e um botão grande "Agendar Agora" fixo na parte inferior ou bem visível na primeira dobra.
- **Desktop:** Layout lado a lado (imagem à direita, texto e CTAs à esquerda).
- **Bloco de Profissionais:** Um carrossel horizontal (overflow-x-auto no mobile, grid no desktop) exibindo os barbeiros com foto circular (`rounded-full`), nome e especialidade.

### Módulo 2: Catálogo de Serviços (Conversão)
- Exibição em **Bento-Grid** (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`).
- Cada card de serviço deve ter um título nítido, uma breve descrição, e no rodapé um alinhamento flexível entre o preço e o tempo estimado (ambos em `font-mono text-slate-500`).
- Microinteração: Ao passar o mouse (desktop) ou tocar (mobile), o card deve elevar levemente (`hover:-translate-y-1 transition-transform`).

### Módulo 3: Vitrine de Produtos (Cross-sell)
- Cards de produtos focados na imagem e descrição curta.
- **Chips de Estoque Obrigatórios:** Tags monoespaçadas indicando o status do estoque local usando o fundo semântico (Ex: `<span class="bg-emerald-50 text-emerald-700 
font-mono text-[10px] px-2 py-0.5 rounded">DISPONÍVEL</span>`).

### Módulo 4: Central de Transparência e Sorteios (O Core de Fidelização)
Este é o diferencial do portal. Deve ter um design de "cofre/auditoria".
- **Consulta de Bilhetes (Área Interativa):**
  - Um formulário centralizado com um grande input de telefone (com máscara visual automática via JS: `(XX) XXXXX-XXXX`).
  - Botão "Verificar Meus Bilhetes".
  - *Resultado:* Expande um card elegante exibindo a quantidade de bilhetes ativos na campanha vigente e a listagem dos números (ex: `BR-2026-0001`) em tipografia monoespaçada.
- **Galeria Histórica de Ganhadores (Provably Fair):**
  - Uma lista no estilo "timeline" ou grade de cards.
  - Exibe os prêmios passados, a data do sorteio (`font-mono`), o nome do cliente oculto parcialmente (ex: `Carlos F.*** G****` para respeitar a privacidade) e o bilhete vencedor.
  - **Prova Criptográfica:** Exibir o "Hash de Integridade" (`final_audit_hash`) no rodapé do card do ganhador em letras bem pequenas, cinzas (`text-slate-400 text-[9px] font-mono break-all`), 
  com um ícone de cadeado SVG ao lado, para provar que não houve fraude.

---

## ⚙️ 4. EXIGÊNCIAS DE COMPORTAMENTO E INTERATIVIDADE (JS VANILLA)

O código HTML fornecido deve incluir as seguintes lógicas em JS Vanilla:

1. **Navegação Mobile:** Implemente um menu hambúrguer interativo que abre/fecha um painel lateral (`translate-x-full`) para telas pequenas.
2. **Máscara de Input em Tempo Real:** O input da Central de Transparência deve formatar o telefone nativamente conforme o usuário digita.
3. **Smooth Scroll e Sticky Header:** O cabeçalho (Navbar) deve ficar fixo no topo ao rolar a página (`sticky top-0 bg-white/90 backdrop-blur-md`), garantindo acesso rápido ao menu em dispositivos 
móveis.
4. **Sem Flicker no Accordion/Pesquisa:** Quando o usuário pesquisar o bilhete, a revelação do card de resultado deve usar uma transição suave de altura ou opacidade.

---

## 📦 5. ENTREGÁVEIS ESPERADOS PELA IA
Você deve gerar:
1. O código **HTML completo** (estruturado do `<header>` ao `<footer>`) com todas as classes do Tailwind CSS aplicadas para layout, responsividade (`sm:`, `md:`, `lg:`) e tokens do Design System.
2. Todo e qualquer ícone necessário embutido como **SVG inline**.
3. O script **JavaScript Vanilla** encapsulado em uma tag `<script>` no final do arquivo contendo a lógica do menu mobile, das máscaras de input e das interações de UI.