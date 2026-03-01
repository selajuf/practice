<?php
require_once __DIR__ . '/../includes/header.php';

if (!isAdmin()) {
    redirect('/');
}

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_post = $_POST['action'] ?? '';
    
    if ($action_post === 'add' || $action_post === 'edit') {
        $title = sanitize($_POST['title']);
        $body = $_POST['body'];
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        $imagePath = $action_post === 'edit' ? $_POST['current_image'] : null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/' . $fileName;
            }
        }

        if (empty($title) || empty($body)) {
            $error = 'Заголовок и текст обязательны.';
        } else {
            if ($action_post === 'add') {
                $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, body, image) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $title, $body, $imagePath]);
                $success = 'Пост добавлен.';
            } elseif ($action_post === 'edit') {
                $stmt = $pdo->prepare("UPDATE posts SET title = ?, body = ?, image = ? WHERE id = ?");
                $stmt->execute([$title, $body, $imagePath, $id]);
                $success = 'Пост обновлен.';
            }
            $action = 'list';
        }
    } elseif ($action_post === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Пост удален.';
    }
}

if ($action === 'list') {
    $stmt = $pdo->query("SELECT p.*, u.name as author FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    $posts = $stmt->fetchAll();
} elseif ($action === 'edit' || $action === 'add') {
    $post = ['id' => 0, 'title' => '', 'body' => '', 'image' => ''];
    if ($action === 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([(int)$_GET['id']]);
        $post = $stmt->fetch();
    }
}
?>

<h2>Управление постами</h2>

<?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<?php if ($action === 'list'): ?>
    <div style="margin-bottom: 20px;">
        <a href="/admin/posts.php?action=add" class="btn">Добавить пост</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Автор</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><?= htmlspecialchars($p['author']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($p['created_at'])) ?></td>
                    <td>
                        <a href="/admin/posts.php?action=edit&id=<?= $p['id'] ?>" class="btn">Ред.</a>
                        <form action="/admin/posts.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Удалить пост?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-danger">Удал.</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php elseif ($action === 'add' || $action === 'edit'): ?>
    <form action="/admin/posts.php" method="POST" enctype="multipart/form-data" class="form">
        <input type="hidden" name="action" value="<?= $action ?>">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <input type="hidden" name="current_image" value="<?= htmlspecialchars($post['image'] ?? '') ?>">

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" name="title" id="title" required value="<?= htmlspecialchars($post['title']) ?>">
        </div>

        <div class="form-group">
            <label for="body">Текст</label>
            <textarea name="body" id="body" rows="10" required><?= htmlspecialchars($post['body']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="image">Картинка</label>
            <?php if ($post['image']): ?>
                <div><img src="/<?= htmlspecialchars($post['image']) ?>" alt="Текущая картинка" style="max-height: 100px;"></div>
            <?php endif; ?>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="/admin/posts.php" class="btn">Отмена</a>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
