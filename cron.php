<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Infrastructure\DBAccessSQL;
use Infrastructure\DomCrawler;
use Infrastructure\ArticleHtmlFetcher;
use Infrastructure\NewsListExtractor;
use Interfaces\DBArticleAdapter;
use UseCases\ArticleInteractor;

$db = new DBAccessSQL(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_NAME') ?: 'appDB'),
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: ''
);

$crawler = new DomCrawler();
$fetcher = new ArticleHtmlFetcher();
$listExtractor = new NewsListExtractor($crawler);

$articleStorage = new DBArticleAdapter($db);

$interactor = new ArticleInteractor(
    $articleStorage,
    fn($html, $sel, $ex) => $crawler->extractArticle($html, $sel, $ex),
    fn($url) => $listExtractor->fetchLinks($url),
    fn($url) => $fetcher->fetch($url)
);

$sources = [
    'StopGame'  => 'https://stopgame.ru/news',
    'Igromania' => 'https://www.igromania.ru/news/',
];

$saved = $interactor->ingestLatest(
    $sources,
    15,
    new \DateTimeImmutable('now', new \DateTimeZone('UTC'))
);

echo date('Y-m-d H:i:s'), " saved: {$saved}\n";