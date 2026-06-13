# Manual Completo do Usuário: Barber System Pro

Bem-vindo ao manual completo de operação do **Barber System Pro**. Este guia documenta todos os módulos, regras de negócio ocultas, e o passo a passo para utilizar o sistema em sua capacidade máxima.

---

## 1. Primeiros Passos e Visão Geral

O Barber System é uma plataforma de gestão focada na retenção e engajamento de clientes através de mecânicas de gamificação (Sorteios e Bilhetes), com altíssimo rigor de segurança e auditoria 
(Provably Fair).

### 1.1. Autenticação e Interface
- O acesso ao painel de administração é feito por meio da rota segura `/admin/login`.
- A interface utiliza a tecnologia **SPA (Single Page Application)**. Isso significa que ao clicar em menus, as páginas carregam no centro da tela sem recarregar o navegador.
- **Barra de Progresso:** Um indicador azul no topo da tela confirma visualmente que o sistema está carregando a próxima seção.

---

## 2. Dashboard Analytics (Painel Principal)

A tela inicial (`/admin/dashboard`) é o centro nervoso da barbearia.

- **Cards de Métricas Superiores:**
  - **Total de Clientes:** Conta todos os clientes com o status "Ativo".
  - **Novos Clientes (Mês Atual):** Mostra quantos cadastros novos ocorreram no mês calendário atual, permitindo medir o sucesso de campanhas de captação.
  - **Sorteios Ativos:** Sorteios que estão na fase "Aberto" recebendo novos bilhetes.
  - **Sorteios Finalizados:** Histórico de quantas campanhas a barbearia já executou.
- **Gráfico de Evolução Mensal:** Um cruzamento de dados inteligente. Compara a linha de *Clientes Novos* com a linha de *Bilhetes Gerados* nos últimos 6 meses. O objetivo ideal é ver a linha de 
bilhetes subir mais rápido que a de novos clientes, o que significa forte fidelização (pessoas voltando e acumulando pontos).
- **Painéis Inferiores:**
  - **Top 5 Clientes:** Os maiores entusiastas da barbearia. Esta lista os ranqueia pelo total de bilhetes acumulados em toda a história.
  - **Sorteios Ativos e Últimos Ganhadores:** Atalho rápido para visualizar prêmios e quem levou a melhor na última campanha.

---

## 3. Gestão de Clientes

Nesta tela, você gerencia a base de dados de todos que frequentam a barbearia.

### 3.1. Categorias de Cliente
1. **Regular:** O cliente avulso que paga por serviço individual.
2. **Mensalista VIP:** Clientes em planos de assinatura. A configuração de um cliente como VIP pode garantir a ele muito mais bilhetes de sorteio por visita.

### 3.2. Regras e Operações no Cadastro
- **Campos Obrigatórios:** Nome, WhatsApp (para notificações), e CPF.
- **Segurança (LGPD):** O CPF é criptografado no banco de dados. No portal, o nome e o CPF são exibidos com máscaras (Ex: `João S***`, `***.456.789-**`), garantindo privacidade aos ganhadores de sorteio.

- **Data da Última Visita:** Atualize este campo manualmente sempre que o cliente for atendido. O sistema de Sorteios usa esta data para garantir que **apenas clientes recentes recebam bilhetes** 
(evitando premiar pessoas que não vêm há meses).
- **Comunicação Direta:** Pelo painel do cliente, botões rápidos abrem o WhatsApp Web automaticamente já preenchido com o número correto.

---

## 4. O Motor de Sorteios (Raffles)

Este é o diferencial exclusivo do sistema. Ele não faz apenas um "sorteio simples", ele utiliza criptografia avançada chamada **Provably Fair**, idêntica à usada em sistemas de loteria e cassinos 
confiáveis, provando aos clientes que o sorteio não foi manipulado.

### 4.1. Criando a Regra do Sorteio
Ao clicar em "Novo Sorteio", você define:
- **Título e Prêmio:** O que está sendo sorteado (Ex: "Kit Barba", "1 Ano de Corte Grátis").
- **Meta de Dias:** "Considerar apenas quem veio nos últimos X dias". Se preenchido com 30, o sistema ignorará clientes inativos.
- **Proporção VIP/Regular:** Você define, por exemplo, que VIPs recebem **3 bilhetes** e Regulares recebem **1 bilhete**.
- **Cooldown de Ganhador:** Se colocar "3 meses", clientes que ganharam algum sorteio nos últimos 3 meses não recebem bilhetes neste sorteio atual, garantindo rotatividade de prêmios entre a base.

### 4.2. O Ciclo de Vida do Sorteio
Execute as etapas rigorosamente nesta ordem:

1. **Fase 1: Rascunho (Draft)**
   - O sorteio está invisível. Você revisa os prêmios e regras. Ao terminar, clique em **Ativar Sorteio**.
2. **Fase 2: Aberto (Active)**
   - Agora o sorteio aceita bilhetes. Clique em **Distribuir Bilhetes**. O sistema aplicará a proporção configurada para toda a base.
   - *Importante:* Você pode clicar em **Regerar Bilhetes** quantas vezes quiser nesta fase. Se um cliente cortou o cabelo hoje e se qualificou, regere os bilhetes e ele entrará na lista.
3. **Fase 3: Travamento e Segurança (Closed)**
   - Uma vez encerrado o prazo da promoção, você **deve** clicar em **Travar Sementes**.
   - **O que o sistema faz neste momento?** Ele cria uma "impressão digital" (Client Seed Hash) de todos os bilhetes emitidos. Uma vez travado, nenhum bilhete pode ser adicionado ou removido. 
   A barbearia não pode mais alterar a lista para beneficiar "amigos". Isso gera total transparência.
4. **Fase 4: Realizar o Sorteio (Finished)**
   - Com o sorteio travado, clique no botão de **Sorteio Final**.
   - O sistema cruzará a semente travada com o gerador do servidor, aplicando uma matemática complexa. O bilhete vencedor é escolhido de maneira irrefutável. A tela piscará e o grande vencedor será 
   anunciado.
   - Imediatamente, uma notificação para o WhatsApp do vencedor é adicionada à **Fila de Notificações**.

---

## 5. Fila de Notificações (Comunicação)

Localizada no menu lateral esquerdo, é o despachante de mensagens do sistema.

- Toda vez que ocorre um evento (vitória em sorteio, aviso de retorno), um registro cai nesta tabela.
- Você verá o botão verde do **WhatsApp**. Ao clicar, abrirá uma aba direta no WhatsApp Web com o texto pré-pronto (ex: *"Parabéns! Você ganhou o Sorteio..."*).
- Se a mensagem for enviada com sucesso, marque-a como Lida/Concluída para limpar a fila.

---

## 6. Catálogo: Produtos e Serviços

Para que seus clientes vejam o que a barbearia oferece no **Portal Público**, alimente esta seção.

- **Serviços:** Cadastre o nome, a descrição, preço e duração média. Opcionalmente, pode-se enviar uma imagem representativa.
- **Produtos:** Óleos, pomadas e afins que ficam na prateleira da barbearia.

---

## 7. Administração e Configurações de Sistema

Esta área de risco deve ser acessada preferencialmente pelo Dono/Gerente da Barbearia.

### 7.1. Gerenciador de Acessos (Usuários, Funções e Permissões)
- Na guia **Perfis**, você pode definir blocos lógicos como `Admin` e `Barbeiro`.
- Em **Permissões**, você tem um controle granular (Exemplo: "Pode Travar Sorteio", "Pode Apagar Cliente"). Você vincula permissões aos Perfis, e os Perfis aos Usuários.

### 7.2. Gerenciador de Menus
O sistema tem um construtor de Menus Inteligente.
- Achou a barra lateral desorganizada? Entre em `Configurações > Menus`.
- Lá você cria blocos (Ex: "Operacional", "Segurança") e cadastra os ícones (via Google Material Symbols) e a Rota para onde o clique leva. Ao salvar, a barra lateral de todo o sistema se adapta 
instantaneamente.

### 7.3. Portal Builder (Site Público)
O sistema alimenta dinamicamente o site que os clientes enxergam (Ex: `barbearia.com.br`).
- Em `Portal > Configurações`, troque a cor principal, o texto de introdução e links de redes sociais.
- Em `Portal > Profissionais`, cadastre os membros da equipe para exibição na página da barbearia.

### 7.4. Trilhas de Auditoria (O Cofre do Sistema)
Para prevenir fraudes internas de funcionários:
- A tela **Logs de Sistema** audita cada passo crítico.
- Se alguém gerou bilhetes de sorteio, ou executou um sorteio, o sistema cria um carimbo com o IP, o dia, a hora exata e o Hash de integridade.
- Nunca um dado crucial é apagado permanentemente (conceito de Soft Deletes é usado no banco), e o Log de Auditoria não pode ser deletado por usuários comuns.

---

## Dicas Finais e Boas Práticas

> [!TIP]
> **Fidelização Perfeita:** A chave para fazer o Barber System Pro trabalhar para você é a constância na atualização de **Data da Última Visita**. Instrua os barbeiros/recepção a abrir o perfil do 
cliente assim que o corte acabar e atualizar essa data. É esse ato simples que garantirá a validade dos bilhetes dele nos sorteios futuros.

> [!WARNING]
> **Segurança de Sorteio:** Uma vez que você clica em "Travar Sementes (Lock)", não há volta. Verifique a lista de bilhetes e garanta que todos os clientes válidos estão lá antes de prosseguir. Esta é 
uma premissa de segurança da loteria inegociável.
