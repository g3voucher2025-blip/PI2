# 🚀 Início Rápido - Sistema Hospitalar

## ⚡ Instalação em 3 Passos

### Windows

1. **Execute o instalador:**
   ```cmd
   install.bat
   ```

2. **Configure o banco:**
   ```cmd
   setup-database.bat
   ```

3. **Inicie o servidor:**
   ```cmd
   php artisan serve
   ```

**Acesse:** http://localhost:8000
- Email: `admin@hospital.com`
- Senha: `password`

---

### Linux/Mac

1. **Execute o instalador:**
   ```bash
   chmod +x install.sh setup-database.sh
   ./install.sh
   ```

2. **Configure o banco:**
   ```bash
   ./setup-database.sh
   ```

3. **Inicie o servidor:**
   ```bash
   php artisan serve
   ```

**Acesse:** http://localhost:8000
- Email: `admin@hospital.com`
- Senha: `password`

---

## 🐳 Com Docker (Mais Fácil!)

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

---

## 🌐 Deploy Online (Railway - Grátis)

1. Acesse: https://railway.app
2. Conecte seu GitHub
3. Selecione este repositório
4. Adicione serviço MySQL
5. Configure variáveis de ambiente
6. Deploy automático! 🎉

**Pronto!** Seu sistema estará online em minutos.

---

## 📋 Pré-requisitos

- PHP 8.2+
- Composer
- MySQL/MariaDB
- (Opcional) Docker

---

**Mais detalhes:** Veja `README_INSTALACAO.md`

