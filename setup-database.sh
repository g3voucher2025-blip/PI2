#!/bin/bash

echo "========================================"
echo "  Configuração Automática do Banco de Dados"
echo "========================================"
echo ""

# Verificar se MySQL está instalado
if ! command -v mysql &> /dev/null; then
    echo "[ERRO] MySQL/MariaDB não encontrado!"
    echo "Por favor, instale o MySQL ou MariaDB primeiro"
    exit 1
fi

echo "[1/4] Criando banco de dados..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if [ $? -ne 0 ]; then
    echo "[AVISO] Não foi possível criar o banco automaticamente."
    echo "Por favor, crie manualmente: CREATE DATABASE hospital_db;"
    echo ""
else
    echo "Banco de dados criado com sucesso!"
fi
echo ""

echo "[2/4] Verificando arquivo .env..."
if [ ! -f .env ]; then
    echo "[ERRO] Arquivo .env não encontrado!"
    echo "Execute install.sh primeiro"
    exit 1
fi
echo ""

echo "[3/4] Executando migrações..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao executar migrações!"
    exit 1
fi
echo ""

echo "[4/4] Populando banco de dados com dados iniciais..."
php artisan db:seed --force
if [ $? -ne 0 ]; then
    echo "[AVISO] Falha ao popular banco de dados. Você pode executar manualmente depois."
else
    echo "Dados iniciais inseridos com sucesso!"
fi
echo ""

echo "========================================"
echo "  Configuração concluída!"
echo "========================================"
echo ""
echo "Credenciais padrão:"
echo "Email: admin@hospital.com"
echo "Senha: password"
echo ""
echo "Agora você pode iniciar o servidor:"
echo "php artisan serve"
echo ""

