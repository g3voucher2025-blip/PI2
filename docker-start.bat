@echo off
echo ========================================
echo   Iniciando Sistema Hospitalar com Docker
echo ========================================
echo.

REM Verificar se Docker esta instalado
docker --version >nul 2>&1
if errorlevel 1 (
    echo [ERRO] Docker nao encontrado!
    echo Por favor, instale o Docker Desktop
    echo Download: https://www.docker.com/products/docker-desktop
    pause
    exit /b 1
)

REM Verificar se Docker Compose esta instalado
docker-compose --version >nul 2>&1
if errorlevel 1 (
    echo [ERRO] Docker Compose nao encontrado!
    pause
    exit /b 1
)

echo [1/4] Criando arquivo .env se nao existir...
if not exist .env (
    copy .env.example .env
    echo Arquivo .env criado!
)
echo.

echo [2/4] Configurando .env para Docker...
powershell -Command "(Get-Content .env) -replace 'DB_HOST=.*', 'DB_HOST=db' -replace 'DB_DATABASE=.*', 'DB_DATABASE=hospital_db' -replace 'DB_USERNAME=.*', 'DB_USERNAME=hospital_user' -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=root' | Set-Content .env"
echo.

echo [3/4] Construindo e iniciando containers...
docker-compose up -d --build
if errorlevel 1 (
    echo [ERRO] Falha ao iniciar containers!
    pause
    exit /b 1
)
echo.

echo [4/4] Aguardando banco de dados ficar pronto...
timeout /t 10 /nobreak >nul
echo.

echo Executando migracoes e seeders...
docker-compose exec -T app php artisan key:generate --force
docker-compose exec -T app php artisan migrate --force
docker-compose exec -T app php artisan db:seed --force
echo.

echo ========================================
echo   Sistema iniciado com sucesso!
echo ========================================
echo.
echo Acesse o sistema em:
echo http://localhost:8000
echo.
echo PHPMyAdmin disponivel em:
echo http://localhost:8080
echo.
echo Credenciais padrao:
echo Email: admin@hospital.com
echo Senha: password
echo.
echo Para parar o sistema:
echo docker-compose down
echo.
pause

