# Guia de Instalação - Sistema Hospitalar

## Pré-requisitos

- PHP 8.1 ou superior
- Composer
- MySQL 5.7 ou superior
- Node.js e NPM (opcional, para assets)

## Passos de Instalação

### 1. Instalar Dependências

```bash
composer install
```

### 2. Configurar Ambiente

Copie o arquivo `.env.example` para `.env`:

```bash
copy .env.example .env
```

Edite o arquivo `.env` e configure:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 3. Gerar Chave da Aplicação

```bash
php artisan key:generate
```

### 4. Criar Banco de Dados

Crie o banco de dados MySQL:

```sql
CREATE DATABASE hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Executar Migrations e Seeders

```bash
php artisan migrate --seed
```

Isso irá:
- Criar todas as tabelas do banco de dados
- Criar roles e permissões
- Criar usuários padrão
- Criar dados iniciais (convênios, leitos, medicamentos, etc.)

### 6. Iniciar Servidor

```bash
php artisan serve
```

O sistema estará disponível em: `http://localhost:8000`

## Credenciais Padrão

Após executar o seeder, você pode fazer login com:

- **Administrador**: admin@hospital.com / password
- **Médico**: medico@hospital.com / password
- **Enfermeiro**: enfermeiro@hospital.com / password
- **Recepção**: recepcao@hospital.com / password

## Estrutura do Sistema

### Funcionalidades Implementadas

1. ✅ **Cadastro e Gestão de Pacientes (PEP)**
   - Cadastro completo de pacientes
   - Prontuário eletrônico
   - Histórico clínico
   - Documentos e exames
   - Evoluções médicas

2. ✅ **Agendamento e Gestão de Consultas/Exames**
   - Agenda médica
   - Reserva de salas
   - Gestão de horários
   - Tipos de atendimento

3. ✅ **Gestão de Profissionais de Saúde**
   - Cadastro de profissionais
   - Controle de escalas
   - Permissões de acesso

4. ✅ **Internações, Leitos e Acompanhamento**
   - Gestão de leitos
   - Movimentação interna
   - Ficha de enfermagem
   - Acompanhamento de sinais vitais

5. ✅ **Prescrição Eletrônica e Dispensação**
   - Prescrição de medicamentos
   - Conferência pela farmácia
   - Registro de administração

6. ✅ **Exames (Laboratório e Imagem)**
   - Solicitação de exames
   - Rastreamento do processo
   - Resultado integrado ao PEP

7. ✅ **Faturamento, Convênios e Guias TISS**
   - Faturamento por convênios
   - Geração de guias TISS
   - Lançamento de procedimentos
   - Auditoria e glosas

8. ✅ **Financeiro**
   - Contas a pagar/receber
   - Relatórios

9. ✅ **Almoxarifado e Farmácia**
   - Controle de estoque
   - Entrada e saída de materiais
   - Lote e validade

10. ✅ **Controle de Acesso, Auditoria e Segurança (LGPD)**
    - Gestão de níveis de permissão
    - Histórico de ações
    - Logs de auditoria

11. ✅ **Relatórios e BI**
    - Dashboard com estatísticas
    - Indicadores hospitalares

12. ✅ **Pronto Atendimento / Triagem**
    - Classificação de risco
    - Fila de atendimento

13. ✅ **Telemedicina**
    - Consultas online
    - Receitas e atestados digitais

14. ✅ **Configurações e Administração Geral**
    - Cadastro de convênios
    - Tipos de procedimentos
    - Templates de prontuário

## Próximos Passos

Para expandir o sistema, você pode:

1. Implementar notificações SMS/WhatsApp/Email
2. Adicionar geração de XML TISS completo
3. Implementar upload de arquivos DICOM
4. Adicionar integração com sistemas externos
5. Implementar relatórios mais detalhados
6. Adicionar gráficos e dashboards avançados
7. Implementar backup automático
8. Adicionar mais validações e regras de negócio

## Suporte

Para dúvidas ou problemas, consulte a documentação do Laravel: https://laravel.com/docs

