-- Esse arquivo é executado automaticamente quando o container do MySQL é criado pela primeira vez.
-- Ele cria o banco de dados e a tabela usada pela aplicação.

CREATE DATABASE IF NOT EXISTS microservicesdb;

USE microservicesdb;

CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo INT,
    nome VARCHAR(50),
    host VARCHAR(100)
);
