<?php
require_once __DIR__ . '/includes/header.php';

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$stmtTotal = $pdo->query("SELECT COUNT(*) FROM posts");
$totalPosts = $stmtTotal->fetchColumn();
$totalPages = ceil($totalPosts / $limit);

$stmt = $pdo->prepare("SELECT p.*, u.name as author_name FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<h2>Последние статьи</h2>

<?php if (count($posts) > 0): ?>
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <h3><a href="/post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
            <div class="post-meta">
                Автор: <strong><?php echo htmlspecialchars($post['author_name']); ?></strong> | 
                <?php echo date('d.m.Y H:i', strtotime($post['created_at'])); ?> |
                <button class="like-btn" data-type="post" data-id="<?php echo $post['id']; ?>">Лайк <span><?php echo $post['likes_count']; ?></span></button>
            </div>
            
            <?php if ($post['image']): ?>
                <img src="/<?php echo htmlspecialchars($post['image']); ?>" alt="Изображение" class="post-image">
            <?php endif; ?>
            
            <p><?php echo nl2br(htmlspecialchars(mb_substr($post['body'], 0, 200))); ?><?php if(mb_strlen($post['body']) > 200) echo '...'; ?></p>
            <a href="/post.php?id=<?php echo $post['id']; ?>" class="btn">Читать далее</a>
        </article>
    <?php endforeach; ?>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="/index.php?page=<?php echo $page - 1; ?>">&laquo; Предыдущая</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/index.php?page=<?php echo $i; ?>" class="<?php echo $i === $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="/index.php?page=<?php echo $page + 1; ?>">Следующая &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

<?php else: ?>
    <p>Пока нет постов.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
