<?php
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    echo "<p>Неверный ID поста.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, u.name as author_name FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<p>Пост не найден.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$stmtComments = $pdo->prepare("SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at DESC");
$stmtComments->execute([$id]);
$comments = $stmtComments->fetchAll();
?>

<article class="post-card">
    <h2><?php echo htmlspecialchars($post['title']); ?></h2>
    <div class="post-meta">
        Автор: <strong><?php echo htmlspecialchars($post['author_name']); ?></strong> | 
        <?php echo date('d.m.Y H:i', strtotime($post['created_at'])); ?> |
        <button class="like-btn" data-type="post" data-id="<?php echo $post['id']; ?>">Лайк <span><?php echo $post['likes_count']; ?></span></button>
    </div>

    <?php if ($post['image']): ?>
        <img src="/<?php echo htmlspecialchars($post['image']); ?>" alt="Изображение" class="post-image">
    <?php endif; ?>

    <div class="post-body">
        <?php echo nl2br(htmlspecialchars($post['body'])); ?>
    </div>
</article>

<div class="comments-section">
    <h3>Комментарии</h3>

    <?php if (isLoggedIn()): ?>
        <form id="comment-form" class="form">
            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
            <div class="form-group">
                <textarea name="body" rows="3" required placeholder="Напишите комментарий..."></textarea>
            </div>
            <button type="submit" class="btn">Отправить</button>
        </form>
    <?php else: ?>
        <p>Чтобы оставить комментарий, <a href="/login.php">войдите</a>.</p>
    <?php endif; ?>

    <div id="comments-list">
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <div class="comment-meta">
                    <strong><?php echo htmlspecialchars($comment['name']); ?></strong> - 
                    <?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?>
                    <button class="like-btn" data-type="comment" data-id="<?php echo $comment['id']; ?>">Лайк <span><?php echo $comment['likes_count']; ?></span></button>
                </div>
                <p><?php echo nl2br(htmlspecialchars($comment['body'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
