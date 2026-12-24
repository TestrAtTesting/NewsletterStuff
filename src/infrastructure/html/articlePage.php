<?php
require __DIR__ . '/vendor/autoload.php';

use Domain\Article;
use Infrastructure\DBAccessSQL;
use Interfaces\DBArticleAdapter;
use UseCases\ArticleInteractor;
use UseCases\UserInteractor;
use Interfaces\DBUserAdapter;



function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function notFound(): never
{
    http_response_code(404);
    exit('Article not found');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
if ($id < 1) {
    notFound();
}

$db = new DBAccessSQL(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: 'db', getenv('DB_NAME') ?: 'appDB'),
    getenv('DB_USER') ?: 'user',
    getenv('DB_PASSWORD') ?: 'password',
);

$stub = static fn () => throw new \LogicException('Read-only page');
$articleInteractor = new ArticleInteractor(new DBArticleAdapter($db), $stub, $stub, $stub);

$article = $articleInteractor->findArticle($id) ?? notFound();

$userInteractor = new UserInteractor(new DBUserAdapter($db));
$currentUser = null;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']),
    ]);
}

if (isset($_SESSION['login'], $_SESSION['password'])) {
    $currentUser = $userInteractor->attemptSessionLogin($_SESSION['login'], $_SESSION['password']);
    if ($currentUser == null) {
        $_SESSION = [];
    } else {
        $_SESSION['user'] = $currentUser;
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($article->getTitle()) ?> — News Aggregator</title>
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
    <h1 class="article-title"><?= h($article->getTitle()) ?></h1>

    <p class="article-meta">
        <a href="<?= h($article->getUrl()) ?>" target="_blank" rel="noopener noreferrer">Источник</a>
    </p>

    <div class="article-content">
        <?= $article->getContent() ?>
    </div>

    <div class="article-actions">
        <a href="/commentsPage.php?id=<?= $article->getId() ?>" class="btn">Показать комментарии</a>
    </div>
    <p><?php echo $currentUser?></p>
</main>

</body>
</html>