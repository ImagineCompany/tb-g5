-- ============================================
-- Sistema de Tabelas G5
-- Script de Criação do Banco de Dados
-- ============================================

-- Cria o banco de dados
CREATE DATABASE IF NOT EXISTS tb_g5
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tb_g5;

-- ============================================
-- Tabela: tabelas_g5
-- Descrição: Armazena as tabelas de preços/simulações
-- ============================================

CREATE TABLE IF NOT EXISTS tabelas_g5 (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ID único da tabela',
    nome VARCHAR(255) NOT NULL COMMENT 'Nome da tabela',
    descricao TEXT COMMENT 'Descrição detalhada da tabela',
    tipo_setup VARCHAR(100) COMMENT 'Tipo de configuração/setup',
    termo_isencao TEXT COMMENT 'Termo de isenção apresentado ao cliente',
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação do registro',
    user_id INT NOT NULL COMMENT 'ID do usuário que criou a tabela',

    INDEX idx_user_id (user_id),
    INDEX idx_data_criacao (data_criacao)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci
COMMENT='Tabelas de preços e simulações do sistema G5';

-- ============================================
-- Dados de Teste (Opcional)
-- ============================================

-- Inserir tabela de exemplo
INSERT INTO tabelas_g5 (nome, descricao, tipo_setup, termo_isencao, user_id) VALUES
(
    'Tabela Padrão 2024',
    'Tabela de preços padrão para simulações',
    'Padrão',
    'O CLIENTE declara estar ciente das taxas e condições apresentadas nesta simulação. Os valores são estimados e podem sofrer variações conforme data de liquidação e análise de crédito.',
    1
),
(
    'Tabela Premium',
    'Tabela para clientes premium com condições especiais',
    'Premium',
    'O CLIENTE declara estar ciente das taxas e condições apresentadas nesta simulação. Os valores são estimados e podem sofrer variações conforme data de liquidação e análise de crédito.',
    1
);

-- ============================================
-- Verificação
-- ============================================

-- Exibe as tabelas criadas
SELECT * FROM tabelas_g5;

-- Exibe a estrutura da tabela
DESCRIBE tabelas_g5;
