<?php
require_once __DIR__ . '/includes/header.php';

if (isLoggedIn()) {
    redirect('/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Введите email и пароль.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            redirect('/');
        } else {
            $error = 'Неверный email или пароль.';
        }
    }
}
?>

<div class="auth-container">
    <h2>Вход</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form action="/login.php" method="POST" class="form">
        <div class="form-group">
            <label for="email">Email / Логин</label>
            <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Войти</button>
    </form>
    <p class="auth-links">Нет аккаунта? <a href="/register.php">Зарегистрироваться</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
