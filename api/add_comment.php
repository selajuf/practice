<?php
session_start();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $body = trim($_POST['body'] ?? '');
    $user_id = $_SESSION['user_id'];

    if (empty($body) || $post_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Пустой комментарий.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, body) VALUES (?, ?, ?)");
        $stmt->execute([$post_id, $user_id, $body]);
        
        $comment_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.id = ?");
        $stmt->execute([$comment_id]);
        $comment = $stmt->fetch();

        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $comment['id'],
                'name' => $comment['name'],
                'body' => $comment['body'],
                'created_at' => date('d.m.Y H:i', strtotime($comment['created_at']))
            ]
        ]);
    } catch (\PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод.']);
}
