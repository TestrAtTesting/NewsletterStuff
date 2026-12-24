<?php
namespace Domain;

interface ArticleStorage
{
    public function createArticle(Article $article): void;
    public function findArticle(string $id): ?Article;
    public function updateArticle(Article $article): void;
    public function deleteArticle(string $id): void;
    public function findPublished(int $limit, int $offset): array;
    public function countPublished(): int;
    public function existsByUrl(string $url): bool;
    public function getArticlesFromPage(int $page, int $perPage): array;
    public function countArticles(): int;
}

?>