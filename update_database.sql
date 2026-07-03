-- =========================================================
-- Use este script APENAS se você já tinha instalado o banco
-- antes (com a versão antiga do database.sql) e quer apenas
-- adicionar os novos campos: criado por, atribuído para e cliente.
--
-- Como usar: abra o phpMyAdmin, selecione o banco "todo_db",
-- clique na aba "SQL" e execute este comando.
-- =========================================================

USE todo_db;

ALTER TABLE tasks
  ADD COLUMN IF NOT EXISTS created_by VARCHAR(100) NOT NULL DEFAULT '' AFTER priority,
  ADD COLUMN IF NOT EXISTS assigned_to VARCHAR(100) NOT NULL DEFAULT '' AFTER created_by,
  ADD COLUMN IF NOT EXISTS client VARCHAR(100) NOT NULL DEFAULT '' AFTER assigned_to;
