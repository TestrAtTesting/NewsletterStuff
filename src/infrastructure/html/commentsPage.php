<?php
session_start();
require __DIR__ . '/vendor/autoload.php';

use Domain\Comment;
use Infrastructure\DBAccessSQL;
use Interfaces\DBArticleAdapter;
use Interfaces\DBCommentAdapter;
use Interfaces\DBUserAdapter;
use UseCases\ArticleInteractor;
use UseCases\CommentInteractor;
use UseCases\UserInteractor;

function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function renderCommentTree(array $tree): void
{
    foreach ($tree as $node) {
        /** @var Comment $c */
        $c = $node['comment'];
        echo '<div class="comment">';
        echo '<div class="comment-meta">';
        echo '<strong>' . h($c->getAuthorName()) . '</strong>';
        echo '<time>' . $c->getCreatedAt()->format('d.m.Y H:i') . '</time>';
        echo '</div>';
        echo '<div class="comment-body">' . nl2br(h($c->getContent())) . '</div>';
        if ($node['children'] !== []) {
            renderCommentTree($node['children']);
        }
        echo '</div>';
    }
}

$db = new DBAccessSQL(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: 'db', getenv('DB_NAME') ?: 'appDB'),
    getenv('DB_USER') ?: 'user',
    getenv('DB_PASSWORD') ?: 'password',
);

$userInteractor = new UserInteractor(new DBUserAdapter($db));
$currentUser = null;

if (isset($_SESSION['login'], $_SESSION['password'])) {
    $currentUser = $userInteractor->attemptSessionLogin($_SESSION['login'], $_SESSION['password']);
    if ($currentUser === null) {
        $_SESSION = [];
    } else {
        $_SESSION['user'] = $currentUser;
    }
}

$articleId = (int) ($_GET['id'] ?? 0);
if ($articleId < 1) {
    http_response_code(404);
    exit('Article not found');
}

$stub              = static fn () => throw new \LogicException('Read-only page');
$articleInteractor = new ArticleInteractor(new DBArticleAdapter($db), $stub, $stub, $stub);
$article           = $articleInteractor->findArticle($articleId);

if ($article === null) {
    http_response_code(404);
    exit('Article not found');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($currentUser === null) {
        $error = 'Войдите или зарегистрируйтесь, чтобы оставить комментарий';
    } else {
        $content = trim($_POST['content'] ?? '');
        try {
            (new CommentInteractor(new DBCommentAdapter($db)))
                ->addComment($articleId, $content, $currentUser);
            header('Location: /commentsPage.php?id=' . $articleId);
            exit;
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

$tree = (new CommentInteractor(new DBCommentAdapter($db)))->getTreeForArticle($articleId);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Комментарии — <?= h($article->getTitle()) ?></title>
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
        <a href="/logout.php" class="auth-btn">Выйти</a>
    <?php else: ?>
        <a href="/signUpLogInPage.php" class="auth-btn">Вход/Регистрация</a>
    <?php endif ?>
</header>

<main class="article-page">

    <h1 class="article-title">Комментарии</h1>
    <p class="article-meta">
        К статье: <a href="/articlePage.php?id=<?= $article->getId() ?>"><?= h($article->getTitle()) ?></a>
    </p>

    <div class="comment-form">
        <?php if ($currentUser !== null): ?>
            <form action="/commentsPage.php?id=<?= $article->getId() ?>" method="post">
                <textarea name="content" rows="4" maxlength="2000"
                          placeholder="Ваш комментарий..." required></textarea>
                <button type="submit" class="btn">Отправить</button>
            </form>
        <?php else: ?>
            <p class="comment-login-prompt">
                <a href="/signUpLogInPage.php">Войдите или зарегистрируйтесь</a>,
                чтобы оставить комментарий.
            </p>
        <?php endif ?>

        <?php if ($error !== null): ?>
            <p class="auth-error"><?= h($error) ?></p>
        <?php endif ?>
    </div>

    <div class="comments-tree">
        <?php if ($tree === []): ?>
            <p class="empty">Комментариев пока нет.</p>
        <?php else: ?>
            <?php renderCommentTree($tree) ?>
        <?php endif ?>
    </div>

    <div class="article-actions">
        <a href="/articlePage.php?id=<?= $article->getId() ?>" class="btn">← К статье</a>
    </div>

</main>

</body>
</html>