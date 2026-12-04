-- Criar banco de dados com nome modificado
CREATE DATABASE sistema_jogos;

-- Usar o banco de dados
USE sistema_jogos;

-- Criar tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    senha VARCHAR(255) NOT NULL
);


-- Criar tabela de jogos (modificada para incluir link do YouTube e remover campos)
CREATE TABLE jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    genero VARCHAR(100),
    empresa VARCHAR(100),
    url_jogo VARCHAR(255), -- Novo campo para link do YouTube
   imagem_capa VARCHAR(255),
   descricao TEXT,
);

-- Inserir usuário padrão "admin" e senha "123"
INSERT INTO usuarios (usuario, senha) VALUES ('admin', '$2y$12$zw1c2aDgt4HHnAzXc3g3dOV6Mn96Dm2UaSIketIhYe1xmtuaJG6qa');
