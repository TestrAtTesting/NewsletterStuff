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

    <input type="radio" name="auth-tab" id="tab-login" class="tab-radio" checked>
    <input type="radio" name="auth-tab" id="tab-register" class="tab-radio">

    <div class="auth-box">

        <div class="auth-tabs">
            <label for="tab-login"    class="auth-tab">Вход</label>
            <label for="tab-register" class="auth-tab">Регистрация</label>
        </div>

        <form class="auth-form auth-form-login" action="/signUpLogInPage.php" method="post">
            <input type="text"     name="login"    placeholder="Логин"  aria-label="Логин"  required>
            <input type="password" name="password" placeholder="Пароль" aria-label="Пароль" required>
            <button type="submit" class="btn">Войти</button>
        </form>

        <form class="auth-form auth-form-register" action="/signUpLogInPage.php" method="post">
            <input type="text"     name="display_name" placeholder="Имя"    aria-label="Имя"    required>
            <input type="text"     name="login"        placeholder="Логин"  aria-label="Логин"  required>
            <input type="password" name="password"     placeholder="Пароль" aria-label="Пароль" required>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>

    </div>

</main>
</body>
</html>