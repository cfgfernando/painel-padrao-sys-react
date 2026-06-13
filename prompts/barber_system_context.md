# 🧠 Contexto Master: Barber System Pro

Este documento foi elaborado como um **Prompt de Contexto (System Prompt / Context Injector)**. 
Ele serve para que você (ou qualquer outra Inteligência Artificial) possa assumir o desenvolvimento deste sistema instantaneamente no futuro, com total compreensão da arquitetura, stack tecnológico e regras de negócio.

---

## 1. ⚙️ Stack Tecnológico Atual
- **Backend:** PHP 8.3 / Laravel 11.x
- **Banco de Dados:** MySQL
- **Frontend:** Laravel Blade, Tailwind CSS v3.4, Alpine.js, e jQuery (apenas para máscaras e utilitários rápidos).
- **Tooling:** Vite, Composer.
- **Pacotes Essenciais:**
  - `spatie/laravel-permission` (ACL e Controle de Acessos).
  - `owen-it/laravel-auditing` (Trilha de auditoria das ações administrativas).

---

## 2. 🎨 Design System e UI/UX
O sistema segue uma estética **Clean Admin Dashboard** corporativa e moderna.
- **Paleta de Cores:**
  - `Primary Dark:` `#1c2434` (Sidebar, Header e Tipografia Secundária).
  - `Accent/Action:` `#f59e0b` (Laranja/Âmbar para botões primários e ações de destaque).
  - `Background:` `#f1f5f9` (Cinza claro para a área de trabalho).
  - `Surface:` `#ffffff` (Cartões brancos com bordas sutis `border-gray-200`).
- **Tipografia:** Familia **Libre Franklin** em todo o sistema.
- **UX Geral:** Micro-interações, hover effects suaves, sem alertas nativos do navegador (usamos modais Tailwind customizados), botões com bordas arredondadas (8px para cards, full/pill para botões primários).

---

## 3. 📂 Entidades Principais e Modelagem

### 3.1. `Client` (Clientes)
- **Campos Principais:** `name`, `phone` (somente números no BD), `cpf` (criptografado), `cpf_hash` (para buscas exatas), `category` (enum: `regular` ou `vip_monthly`), `last_service_date`.
- **Regra LGPD:** O CPF nunca é exposto integralmente no frontend público e é armazenado de forma duplamente segura. O `cpf` usa o Cast `encrypted` do Laravel. Buscas por CPF usam o `cpf_hash` para match exato se a string contiver 11 caracteres.

### 3.2. `Raffle` (Motor de Sorteios)
- **Campos Principais:** `title`, `draw_scheduled_at` (Data do sorteio), `status` (`draft`, `active`, `closed`, `finished`), `vip_multiplier`, `regular_multiplier`, `locked_seed`, `winner_ticket_id`.
- **Fases do Sorteio:**
  1. `draft`: Criação.
  2. `active`: O sorteio aceita a geração de bilhetes usando a lógica de distribuição.
  3. `closed`: O sorteio é TRAVADO. O sistema gera uma `locked_seed` contendo o hash de todos os bilhetes emitidos, impedindo fraudes.
  4. `finished`: O sorteio é realizado cruzando a Seed do Servidor com a Lista Fechada.

### 3.3. `RaffleTicket` (Bilhetes)
- **Campos Principais:** `raffle_id`, `client_id`, `ticket_number` (Hash de formato longo para auditoria Provably Fair).

---

## 4. 🧠 Regras de Negócio Ocultas (CRÍTICO)

### Regra 1: Distribuição de Bilhetes e Consumo no Mês
O sistema possui uma trava rigorosa na hora de gerar bilhetes para um sorteio através do escopo `qualifiedForDraw(Carbon $drawDate)`.
- **Cliente VIP (`vip_monthly`):** Sempre se qualifica para os sorteios ativos, ganhando bilhetes multiplicado pela taxa definida (ex: 3x).
- **Cliente Regular:** Só se qualifica para ganhar bilhetes **SE E SOMENTE SE** o seu `last_service_date` possuir o mesmo **Mês e Ano** da data em que o sorteio está agendado (`draw_scheduled_at`). 
  - *Exemplo:* Se o sorteio é 30 de Julho, o cliente regular só ganha bilhete se ele teve um consumo atualizado dentro de Julho.

### Regra 2: Atalho Rápido de Consumo
Na listagem de clientes (Blade views), existe um "Botão Verde (✔️)" de ação rápida ao lado do botão de Edição. Ao clicar nele e confirmar, o sistema faz um POST em `/clients/{id}/register-consumption` atualizando o `last_service_date` daquele cliente para `now()` (hoje). Isso o torna qualificado imediatamente para o sorteio do mês.

### Regra 3: O Buscador Inteligente
A barra de pesquisa na listagem de clientes tem um debounce de **800ms**.
- O sistema intercepta o que é digitado e envia via `?search=valor`.
- No controller, os números são limpos (`$cpfClean`). 
- A Query busca onde: `name LIKE %...%` OU `phone LIKE %valor_limpo%`. 
- **Se** o tamanho do valor digitado for exatamente 11 dígitos numéricos, ele acrescenta o OU `cpf_hash = hash(valor)` permitindo a busca cirúrgica por CPF.

### Regra 4: Fila de Notificações
O sistema possui uma tabela de "Fila de Mensagens" para o WhatsApp. Ao ganhar um sorteio ou ter uma notificação disparada por comandos (`php artisan schedule`), o atendente entra no painel, vê a fila, clica no ícone e a URL do `wa.me` é aberta já com a mensagem preenchida no WhatsApp Web.

---

## 5. 🗺️ Arquitetura de Rotas e Pastas
- As rotas administrativas (Dashboard, Crud de Clientes, Sorteios) estão encapsuladas no prefixo `/admin` ou `/` dependendo do arquivo Web, mas protegidas pelo middleware `auth`.
- **Controllers Principais:** `ClientController`, `RaffleController`, `DashboardController`.
- **Vite:** Os assets estão localizados em `resources/css/app.css` e `resources/js/app.js`. Há um esforço contínuo para não usar tags `<style>` avulsas e focar em classes utilitárias do Tailwind.

---
**Comando Inicial (IA):** "Eu li o contexto mestre do Barber System Pro. Estou pronto para continuar o desenvolvimento mantendo os padrões arquiteturais descritos acima."
