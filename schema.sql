-- Criação do banco de dados para Pet Shop
CREATE DATABASE IF NOT EXISTS petshop_db;
USE petshop_db;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    endereco TEXT,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente',
    -- Adicionando campos de segurança
    salt VARCHAR(32) NOT NULL,
    tentativas_login INT DEFAULT 0,
    bloqueado_ate TIMESTAMP NULL,
    ultimo_login TIMESTAMP NULL,
    token_reset VARCHAR(64) NULL,
    token_reset_expira TIMESTAMP NULL,
    email_verificado BOOLEAN DEFAULT FALSE,
    token_verificacao VARCHAR(64) NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de serviços
CREATE TABLE servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    duracao INT NOT NULL COMMENT 'Duração em minutos',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de agendamentos
CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    servico_id INT NOT NULL,
    data_agendamento DATETIME NOT NULL,
    nome_pet VARCHAR(100) NOT NULL,
    raca_pet VARCHAR(50),
    observacoes TEXT,
    status ENUM('agendado', 'confirmado', 'em_andamento', 'concluido', 'cancelado') DEFAULT 'agendado',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (servico_id) REFERENCES servicos(id)
);

-- Tabela para logs de segurança
CREATE TABLE logs_seguranca (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    acao VARCHAR(50) NOT NULL,
    detalhes TEXT,
    sucesso BOOLEAN NOT NULL,
    data_evento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabela para sessões ativas
CREATE TABLE sessoes_ativas (
    id VARCHAR(128) PRIMARY KEY,
    usuario_id INT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_expiracao TIMESTAMP NOT NULL,
    ativa BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Inserir dados iniciais
INSERT INTO usuarios (nome, email, senha, salt, tipo, email_verificado) VALUES 
('Administrador', 'admin@petshop.com', '$2y$12$LQ1t.1OFmMBczjgxnVAinOeWiJXNyh6LoLPMxcIpjEGLvhHBZKvAu', 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6', 'admin', TRUE);

INSERT INTO servicos (nome, descricao, preco, duracao) VALUES 
('Banho Simples', 'Banho com shampoo neutro e secagem', 25.00, 60),
('Banho e Tosa', 'Banho completo com tosa higiênica', 45.00, 90),
('Tosa Completa', 'Tosa artística com banho incluído', 65.00, 120),
('Banho Medicinal', 'Banho com produtos específicos para problemas de pele', 35.00, 75);
