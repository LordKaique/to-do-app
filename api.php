<?php
// =========================================================
// API simples de CRUD para as tarefas.
// Endpoints:
//   GET    api.php            -> lista todas as tarefas
//   POST   api.php            -> cria uma tarefa { text, priority }
//   PUT    api.php?id=1       -> atualiza uma tarefa { text?, priority?, done? }
//   DELETE api.php?id=1       -> remove uma tarefa
//   DELETE api.php?done=1     -> remove todas as tarefas concluídas
// =========================================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':
        $stmt = $pdo->query('SELECT id, text, priority, created_by, assigned_to, client, done, created_at FROM tasks ORDER BY created_at DESC');
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($tasks as &$t) {
            $t['done'] = (bool) $t['done'];
            $t['id'] = (int) $t['id'];
        }
        echo json_encode($tasks);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $text = trim($data['text'] ?? '');
        $priority = $data['priority'] ?? 'media';
        $createdBy = trim($data['created_by'] ?? '');
        $assignedTo = trim($data['assigned_to'] ?? '');
        $client = trim($data['client'] ?? '');

        if ($text === '') {
            http_response_code(400);
            echo json_encode(['error' => 'O texto da tarefa é obrigatório.']);
            exit;
        }
        if (!in_array($priority, ['baixa', 'media', 'alta'], true)) {
            $priority = 'media';
        }

        $stmt = $pdo->prepare('INSERT INTO tasks (text, priority, created_by, assigned_to, client, done) VALUES (:text, :priority, :created_by, :assigned_to, :client, 0)');
        $stmt->execute([
            'text' => $text,
            'priority' => $priority,
            'created_by' => $createdBy,
            'assigned_to' => $assignedTo,
            'client' => $client
        ]);

        $id = (int) $pdo->lastInsertId();
        $stmt = $pdo->prepare('SELECT id, text, priority, created_by, assigned_to, client, done, created_at FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        $task['done'] = (bool) $task['done'];
        $task['id'] = (int) $task['id'];

        http_response_code(201);
        echo json_encode($task);
        break;

    case 'PUT':
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID inválido.']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $fields = [];
        $params = ['id' => $id];

        if (array_key_exists('text', $data)) {
            $fields[] = 'text = :text';
            $params['text'] = trim($data['text']);
        }
        if (array_key_exists('priority', $data) && in_array($data['priority'], ['baixa', 'media', 'alta'], true)) {
            $fields[] = 'priority = :priority';
            $params['priority'] = $data['priority'];
        }
        if (array_key_exists('created_by', $data)) {
            $fields[] = 'created_by = :created_by';
            $params['created_by'] = trim($data['created_by']);
        }
        if (array_key_exists('assigned_to', $data)) {
            $fields[] = 'assigned_to = :assigned_to';
            $params['assigned_to'] = trim($data['assigned_to']);
        }
        if (array_key_exists('client', $data)) {
            $fields[] = 'client = :client';
            $params['client'] = trim($data['client']);
        }
        if (array_key_exists('done', $data)) {
            $fields[] = 'done = :done';
            $params['done'] = $data['done'] ? 1 : 0;
        }

        if (empty($fields)) {
            http_response_code(400);
            echo json_encode(['error' => 'Nenhum campo para atualizar.']);
            exit;
        }

        $sql = 'UPDATE tasks SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $stmt = $pdo->prepare('SELECT id, text, priority, created_by, assigned_to, client, done, created_at FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Tarefa não encontrada.']);
            exit;
        }

        $task['done'] = (bool) $task['done'];
        $task['id'] = (int) $task['id'];
        echo json_encode($task);
        break;

    case 'DELETE':
        if (isset($_GET['done'])) {
            // Remove todas as tarefas concluídas
            $pdo->exec('DELETE FROM tasks WHERE done = 1');
            echo json_encode(['success' => true]);
            exit;
        }

        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID inválido.']);
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
        echo json_encode(['success' => true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método não permitido.']);
        break;
}
