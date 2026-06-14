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

Navegue até a pasta de sites onde ficam os projetos (Geralmente é `/var/www` ou `/var/www/html`):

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

## 3. Configurar o Domínio no Apache (VirtualHost)

Agora precisamos dizer para o Apache onde está a sua aplicação Laravel, criando um arquivo de configuração isolado apenas para o `barbeiro.escrita.online`.

Crie o arquivo do VirtualHost:

```bash
sudo nano /etc/apache2/sites-available/barbeiro.conf
```

Cole o seguinte conteúdo *(Lembre-se de substituir `/var/www/barber` caso você tenha escolhido outro nome de pasta no passo 2)*:

```apache
<VirtualHost *:80>
    ServerName barbeiro.escrita.online
    DocumentRoot /var/www/barber/public

    <Directory /var/www/barber/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/barbeiro-error.log
    CustomLog ${APACHE_LOG_DIR}/barbeiro-access.log combined
</VirtualHost>
```
*(Aperte `Ctrl+O`, `Enter`, e `Ctrl+X` para salvar e sair)*

Ative o site e a reescrita de URL (mod_rewrite):

```bash
sudo a2ensite barbeiro.conf
sudo a2enmod rewrite
```

**Aplique as configurações de forma SEGURA** (O `reload` atualiza as rotas sem desligar e sem prejudicar os outros sites que estão rodando agora):

```bash
sudo systemctl reload apache2
```

---

## 4. Configurar SSL Seguro (HTTPS Gratuito)

Por fim, gere o certificado digital gratuito Let's Encrypt usando o Certbot (Ele vai alterar o VirtualHost para suportar HTTPS sozinho):

```bash
sudo certbot --apache -d barbeiro.escrita.online
```

> [!TIP]
> Siga as instruções na tela do Certbot. Quando ele perguntar se deseja redirecionar o tráfego HTTP para HTTPS (Redirect), escolha a opção **2 (Redirect)**.

---

**Tudo pronto!** 🚀 O seu sistema agora estará rodando seguro e configurado acessando `https://barbeiro.escrita.online/`.
