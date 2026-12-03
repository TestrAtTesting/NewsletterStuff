<?php
namespace Domain;
class Article
{
    private string $id;
    private string $sourceUrl;
    private string $title;
    private string $content;
    private \DateTimeImmutable $publishedAt;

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
    public function getId(){return $this->id;}
    public function getUrl(){return $this->sourceUrl;}
    public function getTitle(){return $this->title;}
    public function getContent(){return $this->content;}
    public function getPublishedAt(){return $this->publishedAt;}
}