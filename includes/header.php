<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniVoice - Ваш блог</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="/" class="logo">UniVoice<span class="logo-dot">.</span></a>
            
            <button class="hamburger" id="hamburger">
                &#9776;
            </button>

            <nav class="nav-links" id="nav-links">
                <a href="/">Главная</a>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="/admin/index.php">Админка</a>
                    <?php endif; ?>
                    <a href="/logout.php">Выйти</a>
                <?php else: ?>
                    <a href="/login.php">Вход</a>
                    <a href="/register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
