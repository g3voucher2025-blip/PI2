# 🏥 Sistema de Gestão Hospitalar

Sistema completo de gestão hospitalar desenvolvido em Laravel 10 com todas as funcionalidades necessárias para administração de um hospital.

## ⚡ Início Rápido

### Windows
```cmd
install.bat
setup-database.bat
php artisan serve
```

### Linux/Mac
```bash
chmod +x install.sh setup-database.sh
./install.sh
./setup-database.sh
php artisan serve
```

### Docker (Mais Fácil!)
```bash
docker-start.bat  # Windows
./docker-start.sh # Linux/Mac
```

**Acesse:** http://localhost:8000
- Email: `admin@hospital.com`
- Senha: `password`

📖 **Guias completos:** 
- [Início Rápido](QUICK_START.md)
- [Instalação Detalhada](README_INSTALACAO.md)

## Funcionalidades

1. **Cadastro e Gestão de Pacientes (PEP)**
2. **Agendamento e Gestão de Consultas/Exames**
3. **Gestão de Profissionais de Saúde**
4. **Internações, Leitos e Acompanhamento**
5. **Prescrição Eletrônica e Dispensação**
6. **Exames (Laboratório e Imagem)**
7. **Faturamento, Convênios e Guias TISS**
8. **Financeiro**
9. **Almoxarifado e Farmácia**
10. **Controle de Acesso, Auditoria e Segurança (LGPD)**
11. **Relatórios e BI**
12. **Pronto Atendimento / Triagem**
13. **Telemedicina**
14. **Configurações e Administração Geral**

## Instalação

1. Clone o repositório
2. Execute `composer install`
3. Copie `.env.example` para `.env`
4. Configure o banco de dados no `.env`
5. Execute `php artisan key:generate`
6. Execute `php artisan migrate --seed`
7. Execute `php artisan serve`

## Credenciais Padrão

- **Admin**: admin@hospital.com / password
- **Médico**: medico@hospital.com / password
- **Enfermeiro**: enfermeiro@hospital.com / password
- **Recepção**: recepcao@hospital.com / password

## Tecnologias

- Laravel 10
- MySQL
- Spatie Laravel Permission (Roles e Permissões)
- Bootstrap 5 (Interface)

