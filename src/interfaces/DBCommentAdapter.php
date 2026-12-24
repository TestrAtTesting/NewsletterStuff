<?php
namespace Interfaces;

use Domain\Comment;
use Domain\CommentStorage;

class DBCommentAdapter implements CommentStorage
{
    public function __construct(private DBAccess $db) {}

    public function createComment(Comment $comment): Comment
    {
        $this->db->execute(
            'INSERT INTO comments (articleId, authorId, authorName, parentId, content, createdAt)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $comment->getArticleId(),
                $comment->getAuthorId(),
                $comment->getAuthorName(),
                $comment->getParentId(),
                $comment->getContent(),
                $comment->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
        );

        return $comment->withId($this->db->lastInsertId());
    }

    public function findComment(int $id): ?Comment
    {
        $rows = $this->db->select('SELECT * FROM comments WHERE id = ? LIMIT 1', [$id]);
        return $rows === [] ? null : $this->hydrate($rows[0]);
    }

    public function findByArticleId(int $articleId): array
    {
        $rows = $this->db->select(
            'SELECT id, articleId, authorId, authorName, parentId, content, createdAt
               FROM comments
              WHERE articleId = ?
              ORDER BY createdAt ASC, id ASC',
            [$articleId],
        );

        return array_map([$this, 'hydrate'], $rows);
    }

    public function updateComment(Comment $comment): void
    {
        $this->db->execute(
            'UPDATE comments SET
            articleId = (?),
            authorId = (?),
            authorName = (?),
            parentId = (?),
            content = (?),
            createdAt = (?)
            WHERE id = (?)',
            [
                $comment->getArticleId(),
                $comment->getAuthorId(),
                $comment->getAuthorName(),
                $comment->getParentId(),
                $comment->getContent(),
                $comment->getCreatedAt(),
                $comment->getId()
            ],
        );
    }

    public function deleteComment(Comment $comment): void
    {
        $this->db->execute(
            'DELETE FROM comments WHERE
             id = (?)',
            [$comment->getId()],
        );
    }

    private function hydrate(array $row): Comment
    {
        return new Comment(
            id:         (int)  $row['id'],
            articleId:  (int)  $row['articleId'],
            authorId:   (int)  $row['authorId'],
            authorName: (string) $row['authorName'],
            parentId:   $row['parentId'] !== null ? (int) $row['parentId'] : null,
            content:    (string) $row['content'],
            createdAt:  $row['createdAt']
                ? new \DateTimeImmutable($row['createdAt'])
                : new \DateTimeImmutable(),
        );
    }
}