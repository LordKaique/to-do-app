<?php
// =========================================================
// Configuração de conexão com o banco de dados.
// Esses dados devem ser os mesmos criados em database.sql.
// =========================================================

$DB_HOST = 'localhost';
$DB_NAME = 'todo_db';
$DB_USER = 'todo_user';
$DB_PASS = 'todo1234';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Erro de conexão com o banco: ' . $e->getMessage()]);
    exit;
}
