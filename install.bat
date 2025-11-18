@echo off
echo ========================================
echo   Instalador Automatico - Sistema Hospitalar
echo ========================================
echo.

REM Verificar se PHP esta instalado
php --version >nul 2>&1
if errorlevel 1 (
    echo [ERRO] PHP nao encontrado!
    echo Por favor, instale o PHP 8.2 ou superior
    echo Download: https://www.php.net/downloads.php
    pause
    exit /b 1
)

REM Verificar se Composer esta instalado
composer --version >nul 2>&1
if errorlevel 1 (
    echo [ERRO] Composer nao encontrado!
    echo Por favor, instale o Composer
    echo Download: https://getcomposer.org/download/
    pause
    exit /b 1
)

REM Verificar se MySQL/MariaDB esta instalado
mysql --version >nul 2>&1
if errorlevel 1 (
    echo [AVISO] MySQL/MariaDB nao encontrado!
    echo Voce precisara configurar o banco de dados manualmente
    echo.
)

echo [1/6] Copiando arquivo de ambiente...
if not exist .env (
    copy .env.example .env
    echo Arquivo .env criado!
) else (
    echo Arquivo .env ja existe.
)
echo.

echo [2/6] Instalando dependencias do Composer...
composer install --no-interaction --prefer-dist --optimize-autoloader
if errorlevel 1 (
    echo [ERRO] Falha ao instalar dependencias do Composer!
    pause
    exit /b 1
)
echo.

echo [3/6] Gerando chave da aplicacao...
php artisan key:generate
echo.

echo [4/6] Criando diretorios necessarios...
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\views mkdir storage\framework\views
if not exist storage\framework\cache mkdir storage\framework\cache
if not exist storage\logs mkdir storage\logs
if not exist bootstrap\cache mkdir bootstrap\cache
echo.

echo [5/6] Configurando permissoes (Windows geralmente nao precisa)...
echo.

echo [6/6] Limpando cache...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
echo.

echo ========================================
echo   Instalacao concluida!
echo ========================================
echo.
echo PROXIMOS PASSOS:
echo.
echo 1. Configure o arquivo .env com suas credenciais do banco de dados:
echo    DB_CONNECTION=mysql
echo    DB_HOST=127.0.0.1
echo    DB_PORT=3306
echo    DB_DATABASE=hospital_db
echo    DB_USERNAME=root
echo    DB_PASSWORD=
echo.
echo 2. Crie o banco de dados:
echo    mysql -u root -e "CREATE DATABASE hospital_db;"
echo.
echo 3. Execute as migracoes e seeders:
echo    php artisan migrate --seed
echo.
echo 4. Inicie o servidor:
echo    php artisan serve
echo.
echo 5. Acesse: http://localhost:8000
echo.
echo Credenciais padrao:
echo Email: admin@hospital.com
echo Senha: password
echo.
pause

