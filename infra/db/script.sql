CREATE DATABASE sistema_simples_lucas;  --Criando o banco de dados "sistemas_simples_m1"

USE sistema_simples_lucas;             --Usando o banco de dados

CREATE TABLE usuarios (                     --Criando uma tabela dentro do banco de dados "sistema_simples_m1"
    id INT AUTO_INCREMENT PRIMARY KEY,      --ID que se auto incrementa como PK
    usuario VARCHAR(87) NOT NULL,           
    senha VARCHAR(255) NOT NULL             
);

INSERT INTO usuarios (usuario, senha) VALUES ('admin','123');   --Inserindo dentro do DB o usuario master (admin) com a senha (123)