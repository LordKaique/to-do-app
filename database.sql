-- =========================================================
-- Banco de dados para o app de Lista de Tarefas
-- Use este arquivo se ainda NÃO criou o banco (instalação nova).
-- Se já criou antes e só quer adicionar os novos campos
-- (criado por / atribuído para / cliente), use update_database.sql.
--
-- Como usar: abra o phpMyAdmin, clique em "Importar" (ou "SQL")
-- e execute este arquivo inteiro.
-- =========================================================

-- 1) Cria o banco de dados
CREATE DATABASE IF NOT EXISTS todo_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE todo_db;

-- 2) Cria a tabela de tarefas
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text VARCHAR(255) NOT NULL,
    priority ENUM('baixa', 'media', 'alta') NOT NULL DEFAULT 'media',
    created_by VARCHAR(100) NOT NULL DEFAULT '',
    assigned_to VARCHAR(100) NOT NULL DEFAULT '',
    client VARCHAR(100) NOT NULL DEFAULT '',
    done TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3) Cria um usuário de banco de dados fácil de lembrar,
--    com acesso total apenas ao banco "todo_db".
--    Login: todo_user
--    Senha: todo1234
CREATE USER IF NOT EXISTS 'todo_user'@'localhost' IDENTIFIED BY 'todo1234';
GRANT ALL PRIVILEGES ON todo_db.* TO 'todo_user'@'localhost';
FLUSH PRIVILEGES;
