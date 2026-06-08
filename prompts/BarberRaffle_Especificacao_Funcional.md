# Especificação Funcional e Operacional — BarberRaffle (v2.0)
**Ecossistema Inteligente de Fidelização, Sorteios e Portal Institucional para Barbearias**

**Autor:** Carlos Fernando Gomes  
**Status:** `Aprovado`  
**Data:** 2026-05-29  
**Arquitetura:** Antigravity Core (Local Single-Tenant / Zero-CDN)  
**Stack de UI:** Laravel 12, Tailwind CSS, JavaScript Vanilla & jQuery

---

## 1. Contexto, Objetivos e Escopo (Context & Vision)

### 1.1 Histórico e Evolução
O projeto **BarberRaffle** nasceu da necessidade de modernizar a retenção de clientes em barbearias de alto padrão, substituindo cartões de fidelidade físicos por um motor de engajamento automatizado.
 Na versão 2.0, o ecossistema evolui de um sistema estritamente gerencial interno para uma plataforma completa de posicionamento de mercado. O sistema agora integra uma interface administrativa local
 de alta densidade de dados com um portal público unificado contendo site institucional, catálogo de produtos e painel de transparência de auditoria.

### 1.2 Premissas Arquiteturais (Filosofia Antigravity)
Em total alinhamento com as restrições técnicas de infraestrutura local, o sistema adota os seguintes pilares:
* **Performance Local Absoluta:** Interfaces fluidas com tempo de resposta inferior a 100ms e re-renderização inteligente.
* **Filosofia Zero-CDN:** Todos os recursos estruturais, fontes (Inter e JetBrains Mono em formato WOFF2) e ícones (SVGs inline) são servidos localmente pela instância Laravel 12, garantindo 
independência de redes externas e conformidade regulatória.
* **Isolamento Single-Tenant:** Cada barbearia opera sua própria instância local isolada, salvaguardando a integridade integral e a privacidade dos dados cadastrais dos clientes.

---

## 2. Módulo de Gestão de Clientes (Back-Office)

A base de fidelização da plataforma reside no acompanhamento das informações de contato e no perfil de consumo do cliente, operado pela equipe interna.

* **Cadastro Simplificado de Clientes:** Painel de inserção rápida de novos clientes coletando Nome Completo, Telefone (com máscara de formatação nacional automática `(XX) XXXXX-XXXX`) e Categoria de 
Assinatura.
* **Segmentação de Clientes (Regulares vs. Mensalistas VIPs):**
    * **Mensalista VIP (Recorrente):** Clientes vinculados a planos de assinatura recorrente da barbearia. Esta categoria premium garante vantagens matemáticas e automáticas no motor de sorteios.
    * **Cliente Regular:** Clientes convencionais que consomem serviços e produtos de forma avulsa.
* **Filtros Avançados e Busca em Tempo Real:** Barra de pesquisa interativa indexada que busca clientes instantaneamente por Nome ou Número de Telefone à medida que o usuário digita (Debounce de 150ms).
 Inclui um seletor visual (*toggle*) para exibir ou ocultar registros inativados.
* **Controle Dinâmico de Status:** Capacidade de alternar o status do cliente entre `Ativo` (em circulação) ou `Inativo` (suspensão temporária da alocação de bilhetes e notificações) sem que os dados 
históricos de campanhas passadas sejam perdidos.
* **Exclusão Segura com Confirmação Dupla:** Mecanismo de deleção lógica acompanhado de um modal personalizado de dupla confirmação visual para evitar a perda acidental de registros de auditoria.

---

## 3. Motor de Sorteios Mensais e Mecânica de Engajamento

O núcleo de entretenimento e marketing de fidelidade baseia-se na execução de campanhas promocionais parametrizadas.

* **Abertura e Planejamento de Campanhas:**
    * **Metadados:** Definição do Nome do Sorteio (ex: *Sorteio de Festas do Peão*) e data de vigência.
    * **Especificação do Prêmio:** Descrição rica do brinde (ex: *Kit Cerveja Artesanal + Pomada Matte Premium*).
* **Alocação Automática de Bilhetes (Incentivo de Fidelidade):**
    * Ao alterar o status de um sorteio para `Ativo`, o motor calcula e distribui de forma matemática os números da sorte.
    * **Regra VIP (Fator de Incentivo):** Clientes com o perfil *Mensalista VIP* recebem automaticamente **3 números da sorte** distintos.
    * **Regra Regular:** Clientes com o perfil *Regular* ativos recebem **1 número da sorte**.
* **Regeneração Dinâmica e Sincronização:** Caso novos clientes sejam integrados ou passem para o status ativo enquanto a campanha já está em andamento, o sistema disponibiliza a função "Regenerar 
Bilhetes" em um único clique, recalculando a matriz de concorrentes sem corromper os bilhetes já distribuídos.
* **Modo Rascunho (Calendário de Marketing):** Permite o cadastro prévio de futuras premiações no estado `Rascunho`, permitindo a organização interna antes da liberação oficial para o portal público.
* **Tabela de Auditoria Visual:** Interface de consulta direta contendo a listagem completa dos bilhetes emitidos, exibindo o ID do bilhete em fonte mono, o nome do cliente associado e a data de 
geração, permitindo a conferência pública antes da execução do sorteio.

---

## 4. Experiência de Sorteio com Suspense Interativo (Live Draw)

Interface desenvolvida para ser projetada em telas ou acompanhada pelo barbeiro e clientes no momento do encerramento da campanha, elevando o valor percebido do prêmio.

* **Modal de Confirmação e Trava Antifraude:** Exige uma confirmação manual dupla antes de processar o encerramento das participações e inicializar a rotina de sorteio.
* **Animação Suspense em Tempo Real (Carrossel Dinâmico):** Ao acionar o sorteio, a interface renderiza um carrossel visual dinâmico de alta taxa de quadros (CSS transitions controladas por JS Vanilla)
, alternando rapidamente o nome de todos os concorrentes aptos durante 5 segundos, criando uma atmosfera de sorteio físico.
* **Exibição Clímax do Vencedor:** Interrupção controlada da animação com a abertura de um modal estilizado em destaque, revelando o nome do grande vencedor, o número do bilhete contemplado, e dados 
para contato imediato.
* **Trava de Segurança Funcional (Anti-Interferência):** Durante a execução da animação de 5 segundos, toda a árvore do DOM da aplicação administrativa é obscurecida por uma camada transparente
 persistente e todos os botões de ação (cadastro, edição, exclusão) são desabilitados via propriedades de estado, prevenindo concorrência de dados ou cliques acidentais.

---

## 5. Fila e Rastreamento de Notificações via WhatsApp

Subsistema local focado em disparar alertas automáticos estruturados para garantir a confiabilidade da campanha.

* **Enfileiramento Inteligente:** Rotinas em segundo plano preparam mensagens personalizadas contendo os números da sorte atribuídos ou o aviso de premiação, inserindo-as em uma fila de prioridade 
local controlada pelo banco de dados.
* **Log de Auditoria de Comunicação:** Painel visual que permite monitorar o fluxo de envio por meio de quatro status semânticos:
    * `Enfileirado` (Aguardando processamento cronometrado).
    * `Enviando` (Processo de handshake com a API de gateway).
    * `Enviado` (Confirmação de entrega bem-sucedida).
    * `Falhou` (Registro detalhado do erro técnico ou indisponibilidade do terminal do cliente).
* **Controle Avançado de Reenvio:** Disponibilização de gatilhos manuais individuais ao lado de mensagens com status `Falhou`, viabilizando o reenvio forçado após correção de oscilações de sinal.
* **Gatilho Direto pós-Sorteio:** Atalho contextual no painel do ganhador que gera um link direto (`wa.me`) pré-formatado com o nome do cliente e o prêmio, permitindo que o administrador inicie o chat 
de entrega com apenas um toque.

---

## 6. Portal Público Integrado (Aba Institucional & Serviços)
*Novo Módulo Expandido — v2.0*

A interface pública voltada para o cliente final, acessível via navegador e otimizada para carregamento instantâneo offline-first.

* **Vitrine Institucional Digital:** Página de apresentação da identidade da barbearia, contando a história do estabelecimento, valores de atendimento tradicional e exibição do corpo de profissionais 
(barbeiros especialistas).
* **Catálogo Estruturado de Serviços:** Listagem dinâmica dividida por categorias (Cabelo, Barba, Tratamentos Estéticos, Combos Completos). Cada item exibe:
    * Nome do serviço com tipografia de destaque (`Inter font-bold text-slate-900`).
    * Tempo estimado de execução em minutos em formato técnico (`JetBrains Mono`).
    * Preço sugerido com formatação de moeda nacional.
* **Direcionamento de Agendamento Facilitado:** Botão integrado de conversão em cada serviço que direciona o cliente automaticamente para o canal de agendamento ágil da barbearia, pré-configurando a
 mensagem com o serviço escolhido.

---

## 7. Catálogo de Venda de Produtos e Cosméticos
*Novo Módulo Expandido — v2.0*

Módulo voltado para a exposição e fomento das vendas de balcão da barbearia (pomadas, óleos, produtos de cuidados pessoais).

* **Exibição em Grid de Alta Densidade (Bento-Style):** Organização visual dos produtos disponíveis em cards sem excesso de decorações, priorizando as informações cruciais de compra.
* **Atributos Técnicos por Item:** Cada produto exposto na vitrine pública exibe de forma clara:
    * Marca, Nome do Produto e Linha.
    * Volume/Peso (ex: `150g`, `30ml`) utilizando a tipografia `font-mono`.
    * Descrição Curta dos benefícios e modo de uso (ex: *Fixação Forte, Efeito Matte Seco*).
    * Valor de venda destacado com contraste semântico.
* **Indicador Visual de Disponibilidade (Estoque Local):** Emissão de pequenos chips compactos baseados nas cores de status para indicar a disponibilidade imediata na loja:
    * `Disponível` (Fundo esmeralda suave com texto verde escuro).
    * `Últimas Unidades` (Fundo âmbar suave com texto marrom/ouro).
    * `Esgotado` (Fundo rosé suave com texto vermelho escuro, desabilitando o botão de reserva).

---

## 8. Painel de Transparência e Publicação de Resultados
*Novo Módulo Expandido — v2.0*

Central pública para onde os clientes são direcionados para auditar a legitimidade dos sorteios promovidos pela barbearia.

* **Consulta Pública de Bilhetes Ativos:** Espaço onde qualquer cliente pode digitar seu número de telefone para verificar quais são os seus bilhetes vigentes na campanha atual, garantindo que suas 
chances foram computadas corretamente de acordo com seu plano (VIP vs Regular).
* **Galeria Histórica de Ganhadores:** Mural cronológico documentando todos os sorteios encerrados na instância. Exibe o nome do prêmio, a data precisa da apuração (`JetBrains Mono`), o nome do 
cliente contemplado ocultando caracteres intermediários por privacidade (ex: `Carlos F.*** G****`) e o número do bilhete campeão.
* **Token de Autenticidade do Sorteio:** Exibição do hash do log de auditoria assinado digitalmente pela instância Antigravity para cada sorteio finalizado, provando visualmente que o resultado não 
sofreu manipulação manual posterior ao encerramento da animação.

---

## 9. Painel Centralizado de Indicadores e Sincronização Inteligente

* **Métricas de Desempenho Administrativo:** Localizadas no topo da tela do back-office, exibindo cartões de dados limpos:
    * *Total de Cadastrados:* Volume total de clientes na base.
    * *Mensalistas VIPs:* Contagem de assinantes ativos recebendo o bônus de 3 bilhetes.
    * *Clientes Regulares:* Volume de clientes avulsos participando com 1 bilhete.
    * *Sorteios Realizados:* Histórico acumulado de campanhas finalizadas.
* **Algoritmo de Sincronização Otimizada (Anti-Flicker):** * O painel executa chamadas em segundo plano a cada 4 segundos para atualizar os indicadores e tabelas de mensagens.
    * **Mecânica Inteligente:** O algoritmo realiza uma comparação profunda de dados (*deep comparison*) entre o payload recebido e o estado atual do DOM. Se não houver alteração material nos valores,
	o sistema impede a re-renderização dos elementos visuais. Isso elimina por completo o efeito de "piscada" (*flicker*) da tela, preservando o estado do scroll e mantendo a navegação do usuário
	inteiramente estável e fluida.

---

## 10. Diretrizes de Interface e Design Tokens Aplicados

Toda a codificação das telas administrativas e portais públicos deve seguir estritamente os padrões de alta performance estabelecidos no manual de identidade visual:

* **Cores de Fundo e Superfície:** Páginas com fundo suave `bg-slate-50` (`#f8fafc`). Painéis e cards em branco puro `bg-white` com bordas finas `border border-slate-200` e cantos arredondados em 
`rounded-xl`. Sombra discreta `shadow-xs`.
* **Tipografia Bifurcada:** Fonte *Inter* para títulos, textos de leitura fluida, botões e labels. Fonte *JetBrains Mono* (`font-mono`) para dados técnicos, números de bilhetes, contadores de estoque,
 preços, durações e hashes de auditoria.
* **Labels de Formulário:** Rótulos padronizados em caixa alta, tamanho reduzido e traço técnico: `text-[10px] font-bold text-slate-500 uppercase tracking-widest font-mono block mb-1.5`.
* **Acentos Semânticos Fixos:**
    * `blue-600` (Azul Real): Elementos interativos de ação principal e foco.
    * `emerald-700` (Esmeralda): Status de sucesso, bilhetes validados e estoque disponível.
    * `amber-700` (Âmbar): Campanhas em rascunho, mensagens na fila e últimas unidades de produto.
    * `rose-700` (Rosé): Falhas de notificação, produtos esgotados e travas críticas de segurança.
