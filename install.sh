#!/bin/bash

echo "========================================"
echo "  Instalador Automatico - Sistema Hospitalar"
echo "========================================"
echo ""

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo "[ERRO] PHP não encontrado!"
    echo "Por favor, instale o PHP 8.2 ou superior"
    echo "Ubuntu/Debian: sudo apt install php8.2-cli php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl"
    exit 1
fi

# Verificar se Composer está instalado
if ! command -v composer &> /dev/null; then
    echo "[ERRO] Composer não encontrado!"
    echo "Por favor, instale o Composer"
    echo "curl -sS https://getcomposer.org/installer | php"
    echo "sudo mv composer.phar /usr/local/bin/composer"
    exit 1
fi

# Verificar se MySQL/MariaDB está instalado
if ! command -v mysql &> /dev/null; then
    echo "[AVISO] MySQL/MariaDB não encontrado!"
    echo "Você precisará configurar o banco de dados manualmente"
    echo ""
fi

echo "[1/6] Copiando arquivo de ambiente..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "Arquivo .env criado!"
else
    echo "Arquivo .env já existe."
fi
echo ""

echo "[2/6] Instalando dependências do Composer..."
composer install --no-interaction --prefer-dist --optimize-autoloader
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao instalar dependências do Composer!"
    exit 1
fi
echo ""

echo "[3/6] Gerando chave da aplicação..."
php artisan key:generate
echo ""

echo "[4/6] Criando diretórios necessários..."
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/logs
mkdir -p bootstrap/cache
echo ""

echo "[5/6] Configurando permissões..."
chmod -R 775 storage
chmod -R 775 bootstrap/cache
echo ""

echo "[6/6] Limpando cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo ""

echo "========================================"
echo "  Instalação concluída!"
echo "========================================"
echo ""
echo "PRÓXIMOS PASSOS:"
echo ""
echo "1. Configure o arquivo .env com suas credenciais do banco de dados:"
echo "   DB_CONNECTION=mysql"
echo "   DB_HOST=127.0.0.1"
echo "   DB_PORT=3306"
echo "   DB_DATABASE=hospital_db"
echo "   DB_USERNAME=root"
echo "   DB_PASSWORD="
echo ""
echo "2. Crie o banco de dados:"
echo "   mysql -u root -e 'CREATE DATABASE hospital_db;'"
echo ""
echo "3. Execute as migrações e seeders:"
echo "   php artisan migrate --seed"
echo ""
echo "4. Inicie o servidor:"
echo "   php artisan serve"
echo ""
echo "5. Acesse: http://localhost:8000"
echo ""
echo "Credenciais padrão:"
echo "Email: admin@hospital.com"
echo "Senha: password"
echo ""

