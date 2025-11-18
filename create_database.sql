-- Script para criar o banco de dados do sistema hospitalar
-- Execute este script no MySQL antes de rodar as migrations

CREATE DATABASE IF NOT EXISTS hospital_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Verificar se foi criado
SHOW DATABASES LIKE 'hospital_db';

