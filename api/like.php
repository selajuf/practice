<?php
session_start();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $user_id = $_SESSION['user_id'];

    if (!in_array($type, ['post', 'comment']) || $id === 0) {
        echo json_encode(['success' => false, 'message' => 'Неверные параметры.']);
        exit;
    }

    $table = $type === 'post' ? 'posts' : 'comments';

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND target_type = ? AND target_id = ?");
        $stmt->execute([$user_id, $type, $id]);
        $like = $stmt->fetch();

        if ($like) {
            $stmt = $pdo->prepare("DELETE FROM likes WHERE id = ?");
            $stmt->execute([$like['id']]);

            $stmt = $pdo->prepare("UPDATE {$table} SET likes_count = likes_count - 1 WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            // Like
            $stmt = $pdo->prepare("INSERT INTO likes (user_id, target_type, target_id) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $type, $id]);

            $stmt = $pdo->prepare("UPDATE {$table} SET likes_count = likes_count + 1 WHERE id = ?");
            $stmt->execute([$id]);
        }

        $stmt = $pdo->prepare("SELECT likes_count FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        $likes_count = $stmt->fetchColumn();

        $pdo->commit();

        echo json_encode(['success' => true, 'likes_count' => $likes_count]);

    } catch (\PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод.']);
}
