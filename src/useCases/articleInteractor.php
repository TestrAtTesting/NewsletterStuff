<?php
namespace UseCases;

use Domain\ArticleStorage;
use Domain\Article;
use Infrastructure\DomCrawler;

final class ArticleInteractor
{
    private ArticleStorage $articleStorage;
    private \Closure $extract;
    public function __construct(ArticleStorage $articleStorage, \Closure $extract) {
        $this->articleStorage = $articleStorage;
        $this->extract = $extract;
    }
    public function addArticle(string $url, string $html, \DateTimeImmutable $now): Article
    {
        $host = parse_url($url, PHP_URL_HOST) ?? '';

        [$name, $class, $excludes] = match (true) {
            str_ends_with($host, 'stopgame.ru')  => ['StopGame',  '_content_1kppv_13', [
                '.game-link .icon',
                '._video-wrapper_1kppv_321',
                '._read-more_1kppv_1986',
            ]],
            str_ends_with($host, 'igromania.ru') => ['Igromania', 'TextContent_text__BydqR', []],
            default => throw new \DomainException("Unsupported source: {$host}"),
        };

        [$title, $content] = ($this->extract)(
            $html,
            ".{$class}",
            $excludes,
        );

        if (trim(strip_tags($content)) === '') {
            throw new \RuntimeException("Empty content for {$url}");
        }

        $article = new Article(
            id:          bin2hex(random_bytes(16)),
            sourceUrl:   $url,
            title:       $title,
            content:     $content,
            publishedAt: $now
        );

        $this->articleStorage->createArticle($article);
        return $article;
    }
    public function ingestLatestArticles(array $sources, int $limitPerSource, \DateTimeImmutable $now){
        $saved = 0;

        foreach ($sources as $sourceName => $listUrl) {
            try {
                $links = ($this->extract)($listUrl);
            } catch (\Throwable $e) {
                error_log("[Ingest] {$sourceName}: не удалось получить список — {$e->getMessage()}");
                continue;
            }

            $links = array_slice($links, 0, $limitPerSource);

            foreach ($links as $url) {
                if ($this->articleStorage->findArticleViaUrl($url)) {
                    continue;
                }

                try {
                    $this->addArticle($url, $html, $now);
                    $saved++;
                } catch (\Throwable $e) {
                    error_log("[Ingest] {$sourceName}: ошибка сохранения {$url} — {$e->getMessage()}");
                }
            }
        }
        return $saved;
    }
    public function loadArticlesPerPage(int $page): void{}
}