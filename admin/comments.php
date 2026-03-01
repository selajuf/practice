<?php
require_once __DIR__ . '/../includes/header.php';

if (!isAdmin()) {
    redirect('/');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Комментарий удален.';
    } else {
        $error = 'Ошибка при удалении.';
    }
}

$stmt = $pdo->query("SELECT c.*, u.name as author, p.title as post_title 
                     FROM comments c 
                     JOIN users u ON c.user_id = u.id 
                     JOIN posts p ON c.post_id = p.id 
                     ORDER BY c.created_at DESC");
$comments = $stmt->fetchAll();
?>

<h2>Управление комментариями</h2>

<?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Текст</th>
            <th>Автор</th>
            <th>Пост</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($comments as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= nl2br(htmlspecialchars(mb_substr($c['body'], 0, 50))) ?><?= mb_strlen($c['body']) > 50 ? '...' : '' ?></td>
                <td><?= htmlspecialchars($c['author']) ?></td>
                <td><a href="/post.php?id=<?= $c['post_id'] ?>"><?= htmlspecialchars($c['post_title']) ?></a></td>
                <td><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></td>
                <td>
                    <form action="/admin/comments.php" method="POST" onsubmit="return confirm('Удалить спам?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
