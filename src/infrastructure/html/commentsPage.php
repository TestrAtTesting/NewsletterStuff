<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Комментарии — News Aggregator</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <a href="/index.php" class="logo">АГРЕГАТОР</a>
    <a href="/signUpLogInPage.php" class="auth-btn">Вход/Регистрация</a>
</header>

<main class="article-page">

    <h1 class="article-title">Комментарии</h1>
    <p class="article-meta">
        К статье: <a href="/article/1">заголовок</a>
    </p>

    <div class="comments-tree">

        <div class="comment">
            <div class="comment-meta">
                <strong>ееееее</strong>
                <time>29.11.2026 14:30</time>
            </div>
            <div class="comment-body">
                еееееее
            </div>

            <div class="comment">
                <div class="comment-meta">
                    <strong>ееееее</strong>
                    <time>29.11.2026 14:35</time>
                    <span class="comment-edited">изменён</span>
                </div>
                <div class="comment-body">
                    ееееее
                </div>

                <div class="comment">
                    <div class="comment-meta">
                        <strong>Иван Петров</strong>
                        <time>29.11.2026 14:40</time>
                    </div>
                    <div class="comment-body">
                        кееееееее
                    </div>
                </div>
            </div>

            <div class="comment">
                <div class="comment-meta">
                    <strong>еееееее</strong>
                    <time>29.11.2026 15:02</time>
                </div>
                <div class="comment-body">
                    еееее
                </div>
            </div>
        </div>

        <div class="comment">
            <div class="comment-meta">
                <strong>ееее</strong>
                <time>29.11.2026 15:10</time>
            </div>
            <div class="comment-body">
                ееееееееее
            </div>
        </div>

    </div>

    <div class="article-actions">
        <a href="/article/1" class="btn">← К статье</a>
    </div>

</main>

</body>
</html>