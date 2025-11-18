# 🏥 Sistema Hospitalar - Guia de Instalação

## 📋 Pré-requisitos

### Opção 1: Instalação Manual (Recomendado para desenvolvimento)

- **PHP 8.2+** com extensões: pdo_mysql, mbstring, xml, curl, gd
- **Composer** 2.0+
- **MySQL 8.0+** ou **MariaDB 10.3+**
- **Node.js** (opcional, para assets)

### Opção 2: Docker (Recomendado para produção/teste rápido)

- **Docker Desktop** (Windows/Mac) ou **Docker Engine** (Linux)
- **Docker Compose**

---

## 🚀 Instalação Rápida

### Windows

1. **Instalação Automática:**
   ```cmd
   install.bat
   ```

2. **Configurar Banco de Dados:**
   ```cmd
   setup-database.bat
   ```

3. **Iniciar Servidor:**
   ```cmd
   php artisan serve
   ```

4. **Acessar:**
   - Sistema: http://localhost:8000
   - Email: admin@hospital.com
   - Senha: password

### Linux/Mac

1. **Dar permissão de execução:**
   ```bash
   chmod +x install.sh setup-database.sh docker-start.sh
   ```

2. **Instalação Automática:**
   ```bash
   ./install.sh
   ```

3. **Configurar Banco de Dados:**
   ```bash
   ./setup-database.sh
   ```

4. **Iniciar Servidor:**
   ```bash
   php artisan serve
   ```

5. **Acessar:**
   - Sistema: http://localhost:8000
   - Email: admin@hospital.com
   - Senha: password

---

## 🐳 Instalação com Docker (Mais Fácil)

### Windows

```cmd
docker-start.bat
```

### Linux/Mac

```bash
chmod +x docker-start.sh
./docker-start.sh
```

**Acessos:**
- Sistema: http://localhost:8000
- PHPMyAdmin: http://localhost:8080
- Email: admin@hospital.com
- Senha: password

**Comandos úteis:**
```bash
# Parar sistema
docker-compose down

# Ver logs
docker-compose logs -f

# Reiniciar
docker-compose restart
```

---

## 🌐 Deploy Online (Hospedagem)

### Opção 1: Railway (Recomendado - Grátis)

1. Acesse: https://railway.app
2. Conecte seu repositório GitHub
3. Adicione serviços:
   - **MySQL** (banco de dados)
   - **Web Service** (aplicação)
4. Configure variáveis de ambiente:
   ```
   APP_ENV=production
   APP_DEBUG=false
   DB_CONNECTION=mysql
   DB_HOST=<host_do_railway>
   DB_DATABASE=<database_do_railway>
   DB_USERNAME=<user_do_railway>
   DB_PASSWORD=<password_do_railway>
   ```
5. Deploy automático!

### Opção 2: Heroku

1. Instale Heroku CLI
2. Execute:
   ```bash
   heroku create seu-app-hospitalar
   heroku addons:create cleardb:ignite
   heroku config:set APP_KEY=$(php artisan key:generate --show)
   git push heroku master
   heroku run php artisan migrate --seed
   ```

### Opção 3: Vercel/Netlify (Frontend) + Backend separado

Para aplicações Laravel, recomendamos Railway ou Heroku.

### Opção 4: Servidor VPS (DigitalOcean, AWS, etc.)

1. Configure servidor Ubuntu
2. Instale: Nginx, PHP-FPM, MySQL
3. Clone repositório
4. Execute `install.sh`
5. Configure Nginx
6. Configure SSL (Let's Encrypt)

---

## 📝 Instalação Manual Passo a Passo

### 1. Clonar Repositório

```bash
git clone https://github.com/g3voucher2025-blip/PI2.git
cd PI2
```

### 2. Instalar Dependências

```bash
composer install
```

### 3. Configurar Ambiente

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar Banco de Dados

Edite `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Criar Banco de Dados

```bash
mysql -u root -e "CREATE DATABASE hospital_db;"
```

### 6. Executar Migrações

```bash
php artisan migrate --seed
```

### 7. Iniciar Servidor

```bash
php artisan serve
```

### 8. Acessar

- URL: http://localhost:8000
- Email: admin@hospital.com
- Senha: password

---

## 🔧 Solução de Problemas

### Erro: "Class not found"
```bash
composer dump-autoload
php artisan optimize:clear
```

### Erro: "Permission denied" (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Erro: "Database connection failed"
- Verifique se MySQL está rodando
- Verifique credenciais no `.env`
- Teste conexão: `mysql -u root -p`

### Erro: "Composer not found"
- Windows: Adicione ao PATH
- Linux: `sudo apt install composer`
- Mac: `brew install composer`

---

## 📦 Estrutura de Arquivos

```
PI2/
├── app/                 # Código da aplicação
├── bootstrap/           # Arquivos de inicialização
├── config/              # Arquivos de configuração
├── database/            # Migrações e seeders
├── public/              # Ponto de entrada público
├── resources/           # Views e assets
├── routes/              # Rotas da aplicação
├── storage/             # Arquivos de armazenamento
├── docker/              # Configurações Docker
├── install.bat          # Instalador Windows
├── install.sh           # Instalador Linux/Mac
├── docker-compose.yml   # Configuração Docker
└── Dockerfile           # Imagem Docker
```

---

## 🆘 Suporte

Para problemas ou dúvidas:
1. Verifique os logs: `storage/logs/laravel.log`
2. Verifique se todas as dependências estão instaladas
3. Execute: `php artisan optimize:clear`

---

## ✅ Checklist de Instalação

- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] MySQL/MariaDB instalado
- [ ] Dependências instaladas (`composer install`)
- [ ] Arquivo `.env` configurado
- [ ] Banco de dados criado
- [ ] Migrações executadas
- [ ] Seeders executados
- [ ] Servidor iniciado
- [ ] Sistema acessível no navegador

---

**Desenvolvido com ❤️ usando Laravel 10**

