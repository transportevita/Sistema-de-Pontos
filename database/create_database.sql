-- Script para criação do banco de dados e tabelas do Sistema de Controle de Ponto
-- Criado para uso com XAMPP/phpMyAdmin

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS sistema_ponto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_ponto;

-- Tabela: Cadastro de funcionários
CREATE TABLE IF NOT EXISTS funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    matricula VARCHAR(50) NOT NULL UNIQUE,
    tipo VARCHAR(100) NOT NULL,
    data_admissao DATE NOT NULL,
    data_demissao DATE NULL,
    situacao ENUM('Ativo', 'Inativo', 'Demitido', 'Licença') NOT NULL DEFAULT 'Ativo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela: Cadastro de Horas
CREATE TABLE IF NOT EXISTS cadastro_horas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    data DATE NOT NULL,
    hora_entrada TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_saida TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') NOT NULL DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: Extras compensatórias
CREATE TABLE IF NOT EXISTS extras_compensatorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    situacao ENUM('Pendente', 'Aprovado', 'Rejeitado') NOT NULL DEFAULT 'Pendente',
    data DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_fim TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') NOT NULL DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: Formulário de justificativas
CREATE TABLE IF NOT EXISTS justificativas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATE NOT NULL,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    observacao TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: A pagar
CREATE TABLE IF NOT EXISTS a_pagar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    linha VARCHAR(100) NOT NULL,
    hora_inicio TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_fim TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') NOT NULL DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: Folga Compensatória
CREATE TABLE IF NOT EXISTS folga_compensatoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    horas_extras_disponivel DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    hora_compensatoria_disponivel DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    data_folga DATE NOT NULL,
    folga_intersticio_disponivel DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: Folga solicitada
CREATE TABLE IF NOT EXISTS folga_solicitada (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    data DATE NOT NULL,
    horas_acumuladas DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    horas_utilizadas DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    horas_restantes DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Tabela: Registros de faltas
CREATE TABLE IF NOT EXISTS registros_faltas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    tipo_licenca VARCHAR(100) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    quantidade_dias INT NOT NULL,
    observacao TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);

-- Inserir dados de exemplo para teste
INSERT INTO funcionarios (nome, cpf, matricula, tipo, data_admissao, situacao) VALUES
('João Silva', '123.456.789-01', 'FUNC001', 'Funcionário CLT', '2024-01-15', 'Ativo'),
('Maria Santos', '987.654.321-02', 'FUNC002', 'Funcionário CLT', '2024-02-01', 'Ativo'),
('Pedro Oliveira', '456.789.123-03', 'FUNC003', 'Terceirizado', '2024-03-10', 'Ativo');

-- Criar índices para melhor performance
CREATE INDEX idx_funcionarios_matricula ON funcionarios(matricula);
CREATE INDEX idx_funcionarios_cpf ON funcionarios(cpf);
CREATE INDEX idx_cadastro_horas_matricula ON cadastro_horas(matricula);
CREATE INDEX idx_cadastro_horas_data ON cadastro_horas(data);
CREATE INDEX idx_extras_compensatorias_matricula ON extras_compensatorias(matricula);
CREATE INDEX idx_justificativas_matricula ON justificativas(matricula);
CREATE INDEX idx_a_pagar_matricula ON a_pagar(matricula);
CREATE INDEX idx_folga_compensatoria_matricula ON folga_compensatoria(matricula);
CREATE INDEX idx_folga_solicitada_matricula ON folga_solicitada(matricula);
CREATE INDEX idx_registros_faltas_matricula ON registros_faltas(matricula);
CREATE INDEX idx_registros_faltas_data_inicio ON registros_faltas(data_inicio);

