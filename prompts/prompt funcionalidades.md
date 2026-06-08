# BarberRaffle — Sistema Inteligente de Fidelização e Sorteios para Barbearias
## Documento de Especificação Funcional e Operacional

Este documento descreve detalhadamente o escopo operacional e todas as funcionalidades práticas da plataforma BarberRaffle, um ecossistema projetado para otimizar a retenção de clientes, 
gerenciar mensalidades e realizar sorteios de brindes com transparência, elegância e automação.

---

## 1. Módulo de Gestão de Clientes

A base de fidelização da barbearia reside no acompanhamento das informações de contato e no perfil do cliente. O sistema oferece suporte total a essa gestão através das seguintes capacidades:

*   **Cadastro Simplificado de Clientes**: Painel de inserção rápida de novos clientes coletando Nome, Telefone com formatação nacional de contato e Categoria de Assinatura.
*   **Segmentação de Clientes (Regulares vs. Mensalistas VIPs)**:
    *   **Mensalista VIP (Recorrente):** Clientes com planos ou assinaturas ativas na barbearia. Esta categoria premium garante vantagens automáticas no sistema de sorteio.
    *   **Cliente Regular:** Clientes convencionais que consomem serviços de forma avulsa.
*   **Filtros Avançados e Busca em Tempo Real**: Barra de pesquisa interativa que busca clientes instantaneamente por Nome ou Número do Telefone. Adicionalmente, possui controle para ocultar ou 
exibir clientes inativados.
*   **Controle de Status do Cliente**: Capacidade de atualizar o status do cliente entre Ativo (em circulação na barbearia) ou Inativo (para interromper a alocação de bilhetes temporariamente) 
sem perder seu histórico de cadastro.
*   **Exclusão Segura com Confirmação Visual**: Proteção para remover permanentemente do banco dados o cadastro de clientes, acompanhado de um modal personalizado de dupla confirmação.

---

## 2. Motor de Sorteios Mensais Automáticos

O principal recurso de entretenimento e engajamento da barbearia é a realização de sorteios periódicos de alta transparência. Esse motor contém:

*   **Abertura e Planejamento de Sorteios (Campanhas)**:
    *   Definição e edição do Nome do Sorteio (ex: *Sorteio de Festas do Peão*).
    *   Descrição detalhada do Prêmio/Brinde a ser entregue (ex: *Kit Cerveja Artesanal + Pomada Matte*).
*   **Alocação Automática de Bilhetes com Incentivo à Fidelização**:
    *   Quando um sorteio é colocado como **Ativo**, o sistema computa e distribui automaticamente os números da sorte.
    *   **Incentivo VIP:** Mensalistas VIPs recebem automaticamente **3 números da sorte** diferentes de forma promocional.
    *   **Clientes Regulares** ativos recebem **1 número da sorte** participante.
*   **Regeneração Dinâmica e Sincronização**: Caso novos clientes sejam cadastrados enquanto um sorteio já está ativo e divulgado, o sistema possibilita regerar e atualizar os números concorrentes 
instantaneamente em um clique, sem alterar o histórico da campanha.
*   **Modo de Rascunho / Planejamento**: Permite cadastrar futuras premiações e sorteios no estado de "Rascunho" para organizar o calendário de marketing da barbearia antes de liberar as participações 
oficiais.
*   **Auditoria Visual de Bilhetes**: Tabela integrada de consulta que exibe todos os bilhetes emitidos, o nome do respectivo cliente e os números reservados para auditoria pública de transparência.

---

## 3. Experiência de Sorteio com Suspense Interativo

Para enriquecer a experiência visual quando o barbeiro decide realizar o sorteio, a plataforma substitui os sorteadores simples por uma interface de entretenimento ao vivo:

*   **Modal Customizado de Confirmação**: Evita fraudes e cliques indesejados ao exigir confirmação manual para encerrar a campanha e iniciar a seleção mecânica.
*   **Animação Suspense em Tempo Real**: Ao acionar o botão de sorteio, o painel exibe um carrossel dinâmico girando aleatoriamente entre o nome de todos os clientes concorrentes na tela durante 
alguns segundos, simulando um sorteio físico.
*   **Exibição Clímax do Vencedor**: Modal estilizado destacando o nome do grande vencedor, o número do bilhete contemplado e detalhes de contato.
*   **Trava de Segurança Funcional (Anti-Interferência)**: Durante os segundos de animação do sorteio, toda a interface da aplicação é desabilitada e obscurecida silenciosamente, protegendo a 
transação contra cliques acidentais em outros botões de cadastro ou exclusão enquanto o processamento ocorre.

---

## 4. Fila e Rastreamento de Notificações via WhatsApp

Para que o cliente sinta maior confiabilidade, o sistema envia mensagens automáticas de notificação por WhatsApp. Suas capacidades incluem:

*   **Enfileiramento Inteligente**: Mensagens para notificar números da sorte atribuídos ou anúncios de contemplação de prêmios são preparadas e listadas em uma fila de envios prioritários de forma 
silenciosa.
*   **Acompanhamento Visual de Status das Mensagens**: O barbeiro pode examinar um log de auditoria monitorando os quatro status de comunicação com o cliente:
    *   **Enfileirado:** Aguardando na fila oficial de processador de envios.
    *   **Enviando:** Sendo despachado no momento pelo integrador.
    *   **Enviado:** Comunicação estabelecida com sucesso.
    *   **Falhou:** Interrupções ou problemas na linha de rede do cliente, exibindo uma mensagem sobre a causa detalhada do contratempo.
*   **Envio Manual / Controle Avançado**: Botões individuais que habilitam o reenvio forçado de mensagens específicas com falhas temporárias de sinal ou conexões instáveis.
*   **Botão de Contato Direto pós-Sorteio**: Atalho otimizado no perfil do ganhador do sorteio para abrir o aplicativo de bate-papo com o link direto e agendar a retirada do prêmio com praticidade.

---

## 5. Central de Indicadores Estruturais e Atualização Otimizada

O sistema possui uma centralizadora transparente de status gerais sempre à vista no topo da página:

*   **Métricas Rápidas de Desempenho**:
    *   *Total de Cadastrados:* Número absoluto de pessoas salvas.
    *   *Mensalistas VIPs:* Contagem de recebimento do bônus triplo de bilhetes.
    *   *Clientes Regulares:* Número de concorrentes padrão do sorteio.
    *   *Sorteios Realizados:* Histórico de sorteios e brindes que já foram finalizados e devidamente auditados.
*   **Histórico Documentado**: Uma galeria de sorteios encerrados que ilustra a data precisa da celebração da premiação, o prêmio entregue, o nome do cliente agraciado e o número do bilhete campeão.
*   **Sincronização Tecnicamente Improvada em Segundo Plano (Anti-Flicker)**:
    *   O painel atualiza todos os seus status a cada 4 segundos. No entanto, o sistema utiliza um algoritmo inteligente que compara se os dados novos são idênticos aos anteriores. Caso sim, a tela 
	não pisca e os elementos visuais não sofrem re-renderização, preservando a navegação do usuário e mantendo a interface leve, estável e fluida.