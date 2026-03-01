<?php
require_once __DIR__ . '/../includes/header.php';

if (!isAdmin()) {
    redirect('/');
}
?>

<h2>Панель администратора</h2>

<div class="admin-menu">
    <ul>
        <li><a href="/admin/posts.php">Управление постами</a></li>
        <li><a href="/admin/comments.php">Управление комментариями</a></li>
    </ul>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
