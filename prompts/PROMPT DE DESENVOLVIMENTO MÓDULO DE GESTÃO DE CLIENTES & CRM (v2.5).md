# 🚀 PROMPT DE DESENVOLVIMENTO: MÓDULO DE GESTÃO DE CLIENTES & CRM (v2.5)

**Ambiente Alvo:** Antigravity Core (Local Single-Tenant / Zero-CDN)
**Stack Obrigatória:** Laravel 12 (Backend), Blade + Tailwind CSS (Interface), JavaScript Vanilla (Interatividade).

---

## 🤖 1. CONTEXTO E PAPEL DO AGENTE
Você é um Engenheiro de Software Full-Stack Sênior encarregado de atualizar o "Módulo de Gestão de Clientes" do ecossistema **BarberRaffle v2.5**. O cadastro deixou de ser apenas uma lista de contatos
 e evoluiu para um mini-CRM. A interface deve coletar tanto os dados estritos para o Motor de Sorteios quanto os dados de inteligência de negócio para fidelização futura.

### 🚫 Restrições de Arquitetura (Obrigatório)
- **Zero-CDN:** Fontes e ícones externos são estritamente proibidos. Use SVGs inline.
- **Design System Antigravity:** Siga rigidamente os padrões visuais, espaçamentos e a tipografia bifurcada (Inter + JetBrains Mono).

---

## 🗄️ 2. MODELAGEM DE DADOS (LARAVEL MIGRATIONS)
A tabela `clients` deve ser atualizada para refletir a divisão entre dados operacionais e dados estratégicos.

**Estrutura esperada para a tabela `clients`:**
- `id` (Primary Key)
- **Dados do Motor de Sorteio:**
  - `name` (string)
  - `phone` (string, unique, formatado)
  - `subscription_status` (enum: 'regular', 'vip')
  - `last_service_date` (date, nullable) - Usado para o filtro de qualificação.
- **Dados Estratégicos (CRM):**
  - `birthdate` (date, nullable)
  - `favorite_barber_id` (foreignId, nullable)
  - `lgpd_opt_in` (boolean, default: false) - Consentimento para marketing.
- `status` (enum: 'active', 'inactive')
- Timestamps & Soft Deletes.

---

## 🎨 3. DIRETRIZES DE UI/UX (FRONT-END REQUIREMENTS)

### Tokens Visuais:
- **Fundo Global:** `bg-slate-50`.
- **Cards de Formulário:** `bg-white border border-slate-200 rounded-xl shadow-xs`.
- **Labels (Padrão Rigoroso):** Todos os campos de formulário DEVEM ser encabeçados por: 
  `<label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5">`

### Tipografia Bifurcada:
- Use **Inter** para nomes, botões e textos gerais.
- Use **JetBrains Mono (`font-mono`)** obrigatoriamente para os campos: Telefone, Data de Nascimento e Data do Último Serviço.

### Estruturação da Tela (Bento-Grid):
Divida a interface de Cadastro/Edição de Cliente em duas colunas principais (`grid grid-cols-1 lg:grid-cols-3 gap-6`):

1. **Coluna Principal (Esquerda - 2/3 da grade): Dados Operacionais e CRM**
   - **Sessão 1: Informações de Contato.** Campos: Nome Completo (Text), Telefone Celular (Text, com máscara), Status do Cliente (Select: Ativo/Inativo).
   - **Sessão 2: Perfil de Fidelização.** Campos: Categoria (Select: Regular, Mensalista VIP), Data de Nascimento (Date), Profissional Favorito (Select).

2. **Coluna Secundária (Direita - 1/3 da grade): Auditoria e Consentimento**
   - **Card de Qualificação:** Campo para "Data do Último Serviço" (Date, usado para os filtros do sorteio).
   - **Card LGPD:** Um checkbox customizado com a cor Esmeralda (`emerald-700`) para "Consentimento Opt-in: Aceita receber notificações de sorteios e ofertas via WhatsApp".
   - **Ações:** Botão primário longo e destacado (`blue-600`) escrito "Salvar Ficha do Cliente".

---

## ⚙️ 4. INTERATIVIDADE E VALIDAÇÕES (JS VANILLA)

O código HTML gerado deve vir acompanhado de um bloco `<script>` em JavaScript Vanilla para garantir a integridade dos dados antes do envio ao backend (Laravel):

1. **Máscara de Telefone:** Implemente uma função no evento `input` que formate o campo de telefone dinamicamente para o padrão nacional em tempo real: `(XX) XXXXX-XXXX`.
2. **Máscara de Datas:** Validação visual para os campos de data no formato `DD/MM/AAAA` (se não usar o input nativo tipo `date`).
3. **Feedback Visual:** Ao marcar o checkbox de "Mensalista VIP", o contorno do select ou card adjacente deve ganhar um realce com `border-emerald-200` e fundo `bg-emerald-50` para reforçar a 
semântica visual.

---

## 📦 5. ENTREGÁVEIS ESPERADOS
Gere os blocos de código na seguinte ordem:
1. Código da `Migration` do Laravel contendo a nova estrutura da tabela `clients`.
2. O arquivo HTML (ou Blade template) contendo a interface completa e estilizada com Tailwind CSS, com as classes exatas descritas.
3. O bloco JavaScript Vanilla contendo a lógica de máscaras e microinterações de formulário.