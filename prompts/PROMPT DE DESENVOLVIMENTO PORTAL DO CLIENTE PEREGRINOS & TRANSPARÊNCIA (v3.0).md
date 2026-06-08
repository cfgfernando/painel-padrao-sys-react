# 🚀 PROMPT DE DESENVOLVIMENTO: PORTAL DO CLIENTE PEREGRINOS & TRANSPARÊNCIA (v3.0)

**Ambiente Alvo:** Antigravity Core (Local Single-Tenant / Zero-CDN)[cite: 10]
**Stack Obrigatória:** HTML5 Semântico, Tailwind CSS, JavaScript Vanilla[cite: 10].
**Foco UX/UI:** Mobile-First responsivo[cite: 10], Luxo Silencioso, Neo-Esqueumorfismo e Minimalismo Escuro[cite: 12].

---

## 🤖 1. CONTEXTO E PAPEL DO AGENTE
Você é um UX/UI Designer e Engenheiro de Front-end Sênior desenvolvendo o **Portal do Cliente** da Barbearia Peregrinos. Este é o ambiente de "vitrine pública" e auditoria. A interface deve evocar a 
sensação de uma marca de herança e luxo moderno (equivalente digital a uma cadeira de couro e um copo de bourbon)[cite: 12], além de transmitir confiança absoluta na auditoria de sorteios[cite: 10].

### 🚫 Restrições de Arquitetura (Obrigatório)
- **Zero-CDN:** Nenhuma requisição externa. Use SVGs inline com estilo afiado e minimalista[cite: 10, 12].
- **Responsividade Absoluta:** O layout nasce no Mobile e expande fluidamente, garantindo áreas de toque confortáveis[cite: 10]. No desktop, use um grid de 12 colunas com margens generosas (64px+) 
para respiro editorial[cite: 12].
- **Single-Tenant:** O código será servido pela instância local isolada[cite: 10].

---

## 🎨 2. DESIGN TOKENS E DIRETRIZES VISUAIS (HERITAGE GOLD)

Utilize `arbitrary values` do Tailwind (ex: `bg-[#121412]`) para aplicar a paleta exata.

### Superfícies, Profundidade e Formas:
- **Fundo Global:** `#121412` (Preto Fosco)[cite: 12].
- **Cards (Bento-Grid):** Superfícies elevadas em `#252525` (Off-Black)[cite: 12].
- **Formas e Bordas:** Arredondamento arquitetônico e masculino de apenas `4px` (`rounded` ou `rounded-sm`)[cite: 12]. Evite cantos muito arredondados (`rounded-2xl` ou `rounded-full` não devem ser 
usados em botões/cards)[cite: 12].
- **Efeito Shimmer (Profundidade):** Não use sombras densas. Aplique uma borda superior de `1px` com 10-15% de opacidade na cor `#F4F3EF` (Creme Vintage) para simular o reflexo da luz na quina dos 
cards[cite: 12].

### Tipografia Editorial:
- **Headlines (Títulos):** `font-serif` (representando Libre Caslon Text) com tracking ajustado (`tracking-tight`) para um ar de capa de revista premium[cite: 12].
- **Corpo, Técnicos e Labels:** `font-sans` (representando Hanken Grotesk). Use para descrições, preços, hashes de auditoria, e números de bilhetes. Labels devem ser em All-Caps (`uppercase`) com 
espaçamento generoso (`tracking-widest`)[cite: 12].

### Paleta Semântica e Acentos:
- **Ouro Rico (`#BF9B30`):** Para CTAs principais e ícones interativos[cite: 12].
- **Ouro Antigo (`#D4AF37`):** Destaques de títulos e transições de `hover` nos cards[cite: 12].
- **Creme Vintage (`#F4F3EF`):** Textos base e bordas sutis. Nunca use branco puro (`#FFFFFF`)[cite: 12].

---

## 📱 3. ESTRUTURA DO PORTAL (MÓDULOS E UX/UI)

O Portal deve ser uma SPA simulada[cite: 10].

### Módulo 1: Navigation Bar & Hero Section
- **Navbar:** Fixa no topo utilizando Glassmorphism: `backdrop-blur-[20px] bg-[#121412]/80` com uma fina linha inferior dourada[cite: 12].
- **Hero:** Imagem/SVG clássico à direita[cite: 10]. Headline serifada "O Refúgio do Homem" em Ouro Antigo. CTA Primário "Agendar Agora" preenchido em Ouro Rico com texto escuro[cite: 12]. Botão 
secundário "Ghost" com borda Creme Vintage que preenche com Ouro Antigo no `hover`[cite: 12].

### Módulo 2: Catálogo de Serviços (A Arte)
- Layout Bento-Grid[cite: 10]. Cards em `#252525`[cite: 12].
- Ao passar o mouse (`hover`), a borda superior de 1px deve acender na cor Ouro Antigo (`#D4AF37`)[cite: 12].
- Preço e tempo alinhados no rodapé do card[cite: 10], usando a fonte Sans-serif[cite: 12].

### Módulo 3: Vitrine de Produtos (O Arsenal)
- Cards de produtos em Off-Black.
- **Chips de Estoque:** Devem ser elegantes e All-Caps. Use o texto na cor Ouro Antigo com fundo transparente ou um preenchimento de ouro com 10% de opacidade (evite verde/vermelho vibrante para 
manter o luxo)[cite: 12].

### Módulo 4: Central de Transparência e Sorteios (O Cofre)
- **Consulta de Bilhetes:** 
  - Input minimalista: Apenas uma linha na borda inferior (`border-b`) em Creme Vintage 30%[cite: 12]. Quando em `:focus`, a borda inferior brilha em Ouro Rico com um leve `drop-shadow` dourado
  [cite: 12].
  - Botão "Verificar" em Ouro Rico[cite: 12].
- **Galeria Histórica de Ganhadores:**
  - Grade de cards exibindo os prêmios passados[cite: 10].
  - **Prova Criptográfica:** Hash de integridade (`final_audit_hash`) no rodapé do card, na fonte Sans-serif técnica, em Creme Vintage com 50% de opacidade para não gritar na tela, acompanhado de um 
  ícone SVG de cadeado[cite: 10, 12].

---

## ⚙️ 4. EXIGÊNCIAS DE COMPORTAMENTO E INTERATIVIDADE (JS VANILLA)

O código HTML deve conter uma tag `<script>` no final com[cite: 10]:

1. **Navegação Mobile:** Menu hambúrguer interativo que abre um painel lateral[cite: 10].
2. **Máscara de Input em Tempo Real:** Formatação automática do input de telefone para `(XX) XXXXX-XXXX` na central de transparência[cite: 10].
3. **Smooth Scroll:** Comportamento de âncora suave para os links do menu[cite: 10].
4. **Interatividade de Profundidade:** Scripts para simular estado "pressionado" em botões (leve `scale-95`) e animações de entrada (Fade-up) utilizando `IntersectionObserver`[cite: 12].

---

## 📦 5. ENTREGÁVEIS ESPERADOS
Gere:
1. O código **HTML completo** aplicando os valores arbitrários Hexadecimais no Tailwind CSS para o modo Dark Minimalism[cite: 10, 12].
2. Todos os ícones embutidos como **SVGs inline** minimalistas e de traços finos (1px)[cite: 12].
3. O script **JavaScript Vanilla** encapsulado contendo as lógicas de interatividade exigidas[cite: 10].