<?php
require_once __DIR__ . '/config/db.php';
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
$pdo->exec("TRUNCATE TABLE likes;");
$pdo->exec("TRUNCATE TABLE comments;");
$pdo->exec("TRUNCATE TABLE posts;");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
echo 'DB cleared.';
