# Guia de Instalação na Digital Ocean (LAMP)

Este guia acompanha o script `deploy.sh` que criamos. Siga o passo a passo no seu **PuTTY** (logado na VPS como `root` ou com privilégios `sudo`).

> [!CAUTION]
> Como você tem **outros sistemas rodando na VPS**, todos os comandos abaixo foram projetados para serem **isolados**. Eles não reiniciarão serviços inteiros bruscamente (apenas farão _reload_) e não alterarão configurações globais do seu Apache ou PHP.

---

## 1. Criar o Banco de Dados MySQL

Primeiro, acesse o console do MySQL:

```bash
mysql -u root -p
```
*(Digite sua senha root do banco quando solicitado)*

Dentro do console do MySQL, execute os seguintes comandos um a um. 
*(Você pode mudar `nome_do_banco`, `usuario_barber` e `sua_senha_forte`)*:

```sql
CREATE DATABASE nome_do_banco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'usuario_barber'@'localhost' IDENTIFIED BY 'sua_senha_forte';

GRANT ALL PRIVILEGES ON nome_do_banco.* TO 'usuario_barber'@'localhost';

FLUSH PRIVILEGES;

EXIT;
```

---

## 2. Fazer o Deploy usando o Script Automatizado

Navegue até a pasta onde ficam os projetos (Geralmente é `/var/www` ou o caminho que o seu subdomínio já está apontando):

```bash
cd /var/www
```

Baixe o script de deploy que criamos direto do seu repositório ou crie ele lá copiando e colando:

```bash
# Se quiser colar o código manualmente lá dentro:
nano deploy.sh
```
*(Cole o código do `deploy.sh`, aperte `Ctrl+O`, `Enter`, `Ctrl+X`)*

Dê permissão de execução e rode o script:

```bash
chmod +x deploy.sh
./deploy.sh
```

> [!NOTE]
> O script é interativo! Ele vai te perguntar a pasta do sistema, as credenciais do seu Github (Usuário e Token) e as informações do Banco de Dados que você criou no **Passo 1**.

---

## 3. Verificação Final do Apache

Como o seu subdomínio `barbeiro.escrita.online` e o **HTTPS/SSL** já estão configurados no Apache, a única coisa que você precisa conferir é se o `DocumentRoot` do VirtualHost desse subdomínio está apontando para a pasta `/public` do projeto que o script de deploy acabou de criar.

Por exemplo, se durante o script você definiu a pasta como `barber`, o seu Apache deve estar apontando para:
`/var/www/barber/public`

Caso contrário, ajuste o caminho no arquivo do seu subdomínio e dê um `sudo systemctl reload apache2`.

---

**Tudo pronto!** 🚀 O seu sistema já estará rodando com segurança através do banco criado de forma isolada!
