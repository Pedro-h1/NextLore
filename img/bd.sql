-- Cria o banco de dados usado pelo NextLore
CREATE DATABASE sistema_jogos;

-- Usar o banco de dados
USE sistema_jogos;

-- Tabela de usuários e hashes de senha
CREATE TABLE
    usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(100) NOT NULL,
        senha VARCHAR(255) NOT NULL
    );

-- Tabela que armazena os jogos cadastrados na biblioteca
CREATE TABLE
    jogos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        genero VARCHAR(100),
        empresa VARCHAR(100),
        url_jogo VARCHAR(255), -- Link externo para abrir o jogo
        imagem_capa VARCHAR(255),
        descricao TEXT
    );

-- Insere o usuário de demonstração (senha 123 armazenada em hash bcrypt)
INSERT INTO
    usuarios (usuario, senha)
VALUES
    (
        'admin',
        '$2y$12$zw1c2aDgt4HHnAzXc3g3dOV6Mn96Dm2UaSIketIhYe1xmtuaJG6qa'
    );