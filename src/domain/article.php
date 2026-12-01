<?php
namespace Domain;
class Article
{
    public string $id;
    public string $sourceUrl;
    public string $title;
    public string $content;
    public \DateTimeImmutable $publishedAt;

    public function __construct(
        $id,
        $sourceUrl,
        $title,
        $content,
        $publishedAt,
    ) {
        if ($id === '') {
            throw new \InvalidArgumentException('Article id cannot be empty');
        }
        if (trim($title) === '') {
            throw new \InvalidArgumentException('Article title cannot be empty');
        }
        if (trim($content) === '') {
            throw new \InvalidArgumentException('Article content cannot be empty');
        }
        if (filter_var($sourceUrl, FILTER_VALIDATE_URL) === false) {
            throw new \InvalidArgumentException("Invalid source URL: {$sourceUrl}");
        }
        $this->id = $id;
        $this->sourceUrl = $sourceUrl;
        $this->title = $title;
        $this->content = $content;
        $this->publishedAt = $publishedAt;
    }
}