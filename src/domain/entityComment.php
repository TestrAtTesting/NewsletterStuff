<?php
class EntityComment
{
    private const MAX_LENGTH = 2000;
    private int $id;
    private int $articleId;
    private int $authorId;
    private string $authorName;
    private ?int $parentId;
    private string $content;
    private \DateTimeImmutable $createdAt;

    public function __construct(
        $id,
        $articleId,
        $authorId,
        $authorName,
        $parentId,
        $content,
        $createdAt
    ) {
        if ($id === null) {
            throw new \InvalidArgumentException('Comment id cannot be empty');
        }
        if ($articleId === null) {
            throw new \InvalidArgumentException('Article id cannot be empty');
        }
        if ($authorId === null) {
            throw new \InvalidArgumentException('Author id cannot be empty');
        }
        if ($authorName === '') {
            throw new \InvalidArgumentException('Author name cannot be empty');
        }
        if ($parentId === '') {
            throw new \InvalidArgumentException('Parent id must be null or non-empty string');
        }
        if ($parentId === $id) {
            throw new \InvalidArgumentException('Comment cannot be its own parent');
        }
        $trimmed = trim($content);
        if ($trimmed === '') {
            throw new \InvalidArgumentException('Comment content cannot be empty');
        }
        if (mb_strlen($trimmed) > self::MAX_LENGTH) {
            throw new \InvalidArgumentException('Comment is too long');
        }
        $this->id = $id;
        $this->articleId = $articleId;
        $this->authorId = $authorId;
        $this->authorName = $authorName;
        $this->parentId = $parentId;
        $this->content = $content;
        $this->createdAt = $createdAt;
    }
}