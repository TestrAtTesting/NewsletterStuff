<?php
namespace UseCases;

use Domain\Article;
use Domain\ArticleStorage;

class ArticleInteractor
{
    public function __construct(
        private ArticleStorage $articleStorage,
        private \Closure $extractArticle,
        private \Closure $extractLinks,
        private \Closure $fetchHtml
    ) {}

    public function addArticle(string $url, string $html, \DateTimeImmutable $now): Article
    {
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $time;

        [$name, $class, $excludes] = match (true) {
            str_ends_with($host, 'stopgame.ru') => ['StopGame', '_content_bquty_13', [
                '.game-link .icon',
                '._gallery-wrapper_bquty_97._full-width_bquty_131',
                '._read-more_bquty_1989._text-width_bquty_115',
                '._video-wrapper_bquty_324._image-width_bquty_120',
            ]],
            str_ends_with($host, 'igromania.ru') => ['Igromania', 'TextContent_text__BydqR', ['h3']],
            default => throw new \DomainException("Unsupported source: {$host}"),
        };

        [$title, $content] = ($this->extractArticle)($html, ".{$class}", $excludes);

        if (!$title) {
            throw new \RuntimeException("Empty title for {$url}");
        }

        if (trim(strip_tags($content)) == '') {
            throw new \RuntimeException("Empty content for {$url}");
        }

        if (str_contains($url, '#comments')){
            throw new \RuntimeException("{$url} is a comments page");
        }

        $article = new Article(
            id: 0,
            sourceUrl: $url,
            title: $title,
            content: $content,
            publishedAt: $now
        );

        $this->articleStorage->createArticle($article);
        return $article;
    }

    public function ingestLatest(array $sources, int $limitPerSource, \DateTimeImmutable $now): int
    {
        $saved = 0;

        foreach ($sources as $sourceName => $listUrl) {
            try {
                $links = ($this->extractLinks)($listUrl);
            } catch (\Throwable $e) {
                error_log("[{$sourceName}] {$e->getMessage()}");
                continue;
            }

            $links = array_slice($links, 0, $limitPerSource);

            foreach ($links as $url) {
                if ($this->articleStorage->existsByUrl($url)) {
                    continue;
                }

                $html = ($this->fetchHtml)($url);
                if ($html == null) {
                    continue;
                }

                try {
                    $this->addArticle($url, $html, $now);
                    $saved++;
                } catch (\Throwable $e) {
                    error_log("[{$sourceName}] {$url}: {$e->getMessage()}");
                }
            }
        }

        return $saved;
    }

    public function getArticlesFromPage(int $page): array
    {
        $page = max(1, $page);
        return $this->articleStorage->getArticlesFromPage($page, 15);
    }

    public function getTotalPages(): int
    {
        $total = $this->articleStorage->countArticles();
        return max(1, (int) ceil($total / 15));
    }

    public function getPerPage(): int
    {
        return 15;
    }

    public function findArticle(int $id): ?Article
    {
        return $this->articleStorage->findArticle($id);
    }



}