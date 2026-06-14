#!/bin/bash

# =========================================================================
# Script de Deploy Automatizado - Barber (Seguro para Ambientes Compartilhados)
# ATENÇÃO: Execute este script na pasta onde deseja instalar o projeto (ex: /var/www)
# Comando sugerido: curl -O <url_do_script> && chmod +x deploy.sh && ./deploy.sh
# =========================================================================

# Cores para o log
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${GREEN}======================================================${NC}"
echo -e "${GREEN}      Iniciando Assistente de Deploy Laravel          ${NC}"
echo -e "${GREEN}======================================================${NC}"

# 1. Coletar Informações
echo -e "\n${YELLOW}IMPORTANTE: Digite exatamente o mesmo nome da pasta que o seu subdomínio Apache já está apontando (DocumentRoot).${NC}"
read -p "Digite o NOME DA PASTA onde o projeto ficara (ex: barber): " FOLDER_NAME
if [ -z "$FOLDER_NAME" ]; then FOLDER_NAME="barber"; fi

if [ -d "$FOLDER_NAME" ]; then
    echo -e "${RED}Erro: A pasta $FOLDER_NAME já existe neste diretório! Escolha outro nome ou apague a pasta.${NC}"
    exit 1
fi

echo -e "\n${YELLOW}--- Configuração do Github ---${NC}"
read -p "Qual é a URL do seu repositório no Github? (ex: usuario/repo): " GITHUB_REPO
read -p "Digite seu usuário do Github: " GITHUB_USER
read -s -p "Digite seu Token de Acesso Pessoal (PAT): " GITHUB_TOKEN
echo ""

# 2. Clonar o Repositório
echo -e "\n${YELLOW}[1/6] Clonando o repositório Github...${NC}"
git clone "https://${GITHUB_USER}:${GITHUB_TOKEN}@github.com/${GITHUB_REPO}.git" "$FOLDER_NAME"

if [ $? -ne 0 ]; then
    echo -e "${RED}Erro ao clonar repositório. Verifique suas credenciais e permissões.${NC}"
    exit 1
fi

cd "$FOLDER_NAME" || exit

# 3. Criar e Configurar o .env
echo -e "\n${YELLOW}[2/6] Configurando o arquivo .env...${NC}"
cp .env.example .env

echo -e "\n${YELLOW}--- Configuração do Banco de Dados ---${NC}"
read -p "Nome do Banco de Dados: " DB_NAME
read -p "Usuário do Banco de Dados: " DB_USER
read -s -p "Senha do Banco de Dados: " DB_PASS
echo ""

# Atualizando o arquivo .env via SED (Seguro)
sed -i "s/DB_DATABASE=.*/DB_DATABASE=${DB_NAME}/g" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=${DB_USER}/g" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=${DB_PASS}/g" .env
sed -i "s/APP_URL=.*/APP_URL=https:\/\/barbeiro.escrita.online/g" .env
sed -i "s/APP_ENV=.*/APP_ENV=production/g" .env
sed -i "s/APP_DEBUG=.*/APP_DEBUG=false/g" .env

# 4. Instalar Dependências do Laravel
echo -e "\n${YELLOW}[3/6] Instalando dependências (Composer)...${NC}"
# Executa sem afetar globalmente
composer install --optimize-autoloader --no-dev

# 5. Configurar Laravel
echo -e "\n${YELLOW}[4/6] Configurando chaves e banco de dados...${NC}"
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link

# Otimizar caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Corrigir Permissões
echo -e "\n${YELLOW}[5/6] Corrigindo permissões de leitura/escrita...${NC}"
# Atribui a permissão apenas às pastas do Laravel local (sem afetar outros sites)
USER_WWW="www-data"
if id "$USER_WWW" &>/dev/null; then
    sudo chown -R $USER_WWW:$USER_WWW storage bootstrap/cache
    sudo chmod -R 775 storage bootstrap/cache
else
    echo -e "${YELLOW}Usuário www-data não encontrado, pulando a reatribuição de dono.${NC}"
fi

echo -e "\n${GREEN}======================================================${NC}"
echo -e "${GREEN} Deploy finalizado com sucesso na pasta '$FOLDER_NAME'! ${NC}"
echo -e "${GREEN}======================================================${NC}"
echo -e "Como o seu subdomínio e HTTPS já estão configurados, apenas"
echo -e "certifique-se de que o Apache está apontando para:"
echo -e "-> $(pwd)/public"
echo -e "Se precisar, ajuste o VirtualHost e dê um 'sudo systemctl reload apache2'"
