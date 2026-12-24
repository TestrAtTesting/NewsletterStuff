<?php
namespace Interfaces;

use Domain\Article;
use Domain\ArticleStorage;

class DBArticleAdapter implements ArticleStorage
{
    public function __construct(private DBAccess $db) {}

    public function createArticle(Article $article): void
    {
        $this->db->execute(
            'INSERT INTO articles (id, sourceUrl, title, content, publishedAt)
             VALUES (?, ?, ?, ?, ?)',
            [
                $article->getId(),
                $article->getUrl(),
                $article->getTitle(),
                $article->getContent(),
                $article->getPublishedAt()->format('Y-m-d H:i:s')
            ]
        );
    }

    public function findArticle(string $id): ?Article
    {
        $rows = $this->db->select('SELECT * FROM articles WHERE id = ?', [$id]);
        return $rows != [] ? $this->hydrate($rows[0]) : null;
    }

    public function findPublished(int $limit, int $offset): array
    {
        $rows = $this->db->select(
            'SELECT * FROM articles ORDER BY publishedAt DESC, id DESC LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
        return array_map([$this, 'hydrate'], $rows);
    }

    public function countPublished(): int
    {
        $rows = $this->db->select('SELECT COUNT(*) AS c FROM articles');
        return (int) ($rows[0]['c'] ?? 0);
    }

    public function existsByUrl(string $url): bool
    {
        $rows = $this->db->select('SELECT 1 FROM articles WHERE sourceUrl = ? LIMIT 1', [$url]);
        return $rows != [];
    }

    public function getArticlesFromPage(int $page, int $perPage): array
    {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $offset  = ($page - 1) * $perPage;

        $rows = $this->db->select(
            "SELECT id, sourceUrl, title, content, publishedAt
            FROM articles
            ORDER BY publishedAt DESC, id DESC
            LIMIT {$perPage} OFFSET {$offset}"
        );

        return array_map([$this, 'hydrate'], $rows);
    }

    public function countArticles(): int
    {
        $rows = $this->db->select('SELECT COUNT(*) AS cnt FROM articles');
        return (int) ($rows[0]['cnt'] ?? 0);
    }

    private function hydrate(array $row): Article
    {
        return new Article(
            id:          (int) $row['id'],
            sourceUrl:   (string) $row['sourceUrl'],
            title:       (string) $row['title'],
            content:     (string) $row['content'],
            publishedAt: $row['publishedAt']
                ? new \DateTimeImmutable($row['publishedAt'])
                : new \DateTimeImmutable(),
        );
    }

    public function updateArticle(Article $article): void {
        $this->db->execute(
            'UPDATE articles SET
                sourceUrl = ?,
                title = ?,
                content = ?,
                publishedAt = ?,
            WHERE id = (?)',
            [
                $article->getUrl(),
                $$article->getTitle(),
                $$article->getContent(),
                $$article->getPublishedAt(),
                $$article->getId()
            ],
        );
    }

    public function deleteArticle(string $id): void {
        $this->db->execute(
            'DELETE FROM articles
            WHERE id = (?)',
            [$id],
        );
    }
}