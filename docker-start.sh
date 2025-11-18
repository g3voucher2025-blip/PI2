#!/bin/bash

echo "========================================"
echo "  Iniciando Sistema Hospitalar com Docker"
echo "========================================"
echo ""

# Verificar se Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "[ERRO] Docker não encontrado!"
    echo "Por favor, instale o Docker"
    echo "Ubuntu/Debian: sudo apt install docker.io docker-compose"
    exit 1
fi

# Verificar se Docker Compose está instalado
if ! command -v docker-compose &> /dev/null; then
    echo "[ERRO] Docker Compose não encontrado!"
    exit 1
fi

echo "[1/4] Criando arquivo .env se não existir..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "Arquivo .env criado!"
fi
echo ""

echo "[2/4] Configurando .env para Docker..."
sed -i 's/DB_HOST=.*/DB_HOST=db/' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=hospital_db/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=hospital_user/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=root/' .env
echo ""

echo "[3/4] Construindo e iniciando containers..."
docker-compose up -d --build
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao iniciar containers!"
    exit 1
fi
echo ""

echo "[4/4] Aguardando banco de dados ficar pronto..."
sleep 10
echo ""

echo "Executando migrações e seeders..."
docker-compose exec -T app php artisan key:generate --force
docker-compose exec -T app php artisan migrate --force
docker-compose exec -T app php artisan db:seed --force
echo ""

echo "========================================"
echo "  Sistema iniciado com sucesso!"
echo "========================================"
echo ""
echo "Acesse o sistema em:"
echo "http://localhost:8000"
echo ""
echo "PHPMyAdmin disponível em:"
echo "http://localhost:8080"
echo ""
echo "Credenciais padrão:"
echo "Email: admin@hospital.com"
echo "Senha: password"
echo ""
echo "Para parar o sistema:"
echo "docker-compose down"
echo ""

