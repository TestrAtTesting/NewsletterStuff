<?php
session_start();
require __DIR__ . '/vendor/autoload.php';

use Infrastructure\DBAccessSQL;
use Interfaces\DBUserAdapter;
use UseCases\UserInteractor;

function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$db = new DBAccessSQL(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: 'db', getenv('DB_NAME') ?: 'appDB'),
    getenv('DB_USER') ?: 'user',
    getenv('DB_PASSWORD') ?: 'password',
);

$interactor = new UserInteractor(new DBUserAdapter($db));

$currentUser = null;

if ($currentUser != null) {
    header('Location: /index.php');
    exit;
}

$error = null;
$activeTab = ($_POST['action'] ?? '') == 'register' ? 'register' : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $login    = $_POST['login']    ?? '';
        $password = $_POST['password'] ?? '';

        $user = match ($_POST['action'] ?? '') {
            'login'    => $interactor->login($_POST['login'], $_POST['password']),
            'register' => $interactor->register($_POST['display_name'] ?? '', $_POST['login'], $_POST['password']),
            default    => throw new \DomainException('Неизвестное действие'),
        };

        session_regenerate_id(true);
        $_SESSION['login']    = $login; 
        $_SESSION['password'] = $password;
        $_SESSION['user']     = $user;

        header('Location: /index.php');
        exit;
    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход / Регистрация — Агрегатор</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
<main class="auth-page">

    <input type="radio" name="auth-tab" id="tab-login"    class="tab-radio" <?= $activeTab === 'login'    ? 'checked' : '' ?>>
    <input type="radio" name="auth-tab" id="tab-register" class="tab-radio" <?= $activeTab === 'register' ? 'checked' : '' ?>>

    <div class="auth-box">
        <div class="auth-tabs">
            <label for="tab-login"    class="auth-tab">Вход</label>
            <label for="tab-register" class="auth-tab">Регистрация</label>
        </div>

        <?php if ($error !== null): ?>
            <p class="auth-error"><?= h($error) ?></p>
        <?php endif ?>

        <form class="auth-form auth-form-login" action="/signUpLogInPage.php" method="post">
            <input type="hidden"   name="action"   value="login">
            <input type="text"     name="login"    placeholder="Логин"  aria-label="Логин"  required>
            <input type="password" name="password" placeholder="Пароль" aria-label="Пароль" required>
            <button type="submit" class="btn">Войти</button>
        </form>

        <form class="auth-form auth-form-register" action="/signUpLogInPage.php" method="post">
            <input type="hidden"   name="action"       value="register">
            <input type="text"     name="display_name" placeholder="Имя"    aria-label="Имя"    required>
            <input type="text"     name="login"        placeholder="Логин"  aria-label="Логин"  required>
            <input type="password" name="password"     placeholder="Пароль" aria-label="Пароль" required>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>
    </div>

</main>
</body>
</html>