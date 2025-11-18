@echo off
echo ========================================
echo   Configuracao Automatica do Banco de Dados
echo ========================================
echo.

REM Verificar se MySQL esta instalado
mysql --version >nul 2>&1
if errorlevel 1 (
    echo [ERRO] MySQL/MariaDB nao encontrado!
    echo Por favor, instale o MySQL ou MariaDB primeiro
    pause
    exit /b 1
)

echo [1/4] Criando banco de dados...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 (
    echo [AVISO] Nao foi possivel criar o banco automaticamente.
    echo Por favor, crie manualmente: CREATE DATABASE hospital_db;
    echo.
) else (
    echo Banco de dados criado com sucesso!
)
echo.

echo [2/4] Verificando arquivo .env...
if not exist .env (
    echo [ERRO] Arquivo .env nao encontrado!
    echo Execute install.bat primeiro
    pause
    exit /b 1
)
echo.

echo [3/4] Executando migracoes...
php artisan migrate --force
if errorlevel 1 (
    echo [ERRO] Falha ao executar migracoes!
    pause
    exit /b 1
)
echo.

echo [4/4] Populando banco de dados com dados iniciais...
php artisan db:seed --force
if errorlevel 1 (
    echo [AVISO] Falha ao popular banco de dados. Voce pode executar manualmente depois.
) else (
    echo Dados iniciais inseridos com sucesso!
)
echo.

echo ========================================
echo   Configuracao concluida!
echo ========================================
echo.
echo Credenciais padrao:
echo Email: admin@hospital.com
echo Senha: password
echo.
echo Agora voce pode iniciar o servidor:
echo php artisan serve
echo.
pause

