<?php
session_start();
require __DIR__ . '/vendor/autoload.php';

use Domain\Article;
use Infrastructure\DBAccessSQL;
use Interfaces\DBArticleAdapter;
use Interfaces\DBUserAdapter;
use UseCases\ArticleInteractor;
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

$userInteractor = new UserInteractor(new DBUserAdapter($db));
$currentUser    = null;

if (isset($_SESSION['login'], $_SESSION['password'])) {
    $currentUser = $userInteractor->attemptSessionLogin($_SESSION['login'], $_SESSION['password']);
    if ($currentUser === null) {
        $_SESSION = [];
    } else {
        $_SESSION['user'] = $currentUser;
    }
}

$stub = static fn () => throw new \LogicException('Read-only page');
$articleInteractor = new ArticleInteractor(new DBArticleAdapter($db), $stub, $stub, $stub);

$page       = max(1, (int) ($_GET['page'] ?? 1));
$articles   = $articleInteractor->getArticlesFromPage($page);
$totalPages = $articleInteractor->getTotalPages();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Aggregator — страница <?= $page ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <a href="/index.php" class="logo">АГРЕГАТОР</a>
    <?php if ($currentUser !== null): ?>
        <span class="user-name"><?= h($currentUser->getName()) ?></span>
    <?php else: ?>
        <a href="/signUpLogInPage.php" class="auth-btn">Вход/Регистрация</a>
    <?php endif ?>
</header>

<main class="article-page">
    <?php if (!$articles): ?><p class="empty">Пока нет статей. Запустите сборщик.</p><?php endif ?>
    <?php foreach ($articles as $article): /** @var Article $article */ ?>
        <article class="article-card">
            <a href="/articlePage.php?id=<?= $article->getId() ?>"><?= h($article->getTitle()) ?></a>
        </article>
    <?php endforeach ?>
</main>

<?php if ($totalPages > 1): ?>
<nav class="pagination">
    <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">←</a><?php endif ?>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?= $i === $page ? "<span class='current'>$i</span>" : "<a href='?page=$i'>$i</a>" ?>
    <?php endfor ?>
    <?php if ($page < $totalPages): ?><a href="?page=<?= $page + 1 ?>">→</a><?php endif ?>
</nav>
<?php endif ?>

</body>
</html>