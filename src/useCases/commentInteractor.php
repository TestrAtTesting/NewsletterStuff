<?php
namespace UseCases;

use Domain\Comment;
use Domain\CommentStorage;
use Domain\User;

class CommentInteractor
{
    public function __construct(private CommentStorage $commentStorage) {}

    public function addComment(int $articleId, string $content, User $author): Comment
    {
        $comment = new Comment(
            id: 0,
            articleId: $articleId,
            authorId: $author->getId(),
            authorName: $author->getName(),
            parentId: null,
            content: trim($content),
            createdAt: new \DateTimeImmutable('now', new \DateTimeZone('Europe/Moscow')),
        );

        return $this->commentStorage->createComment($comment);
    }

    public function getTreeForArticle(int $articleId): array
    {
        $comments = $this->commentStorage->findByArticleId($articleId);

        $byParent = [];
        foreach ($comments as $c) {
            $byParent[$c->getParentId() ?? 0][] = $c;
        }

        return $this->buildTree($byParent, 0);
    }

    private function buildTree(array $byParent, int $parentKey): array
    {
        $tree = [];
        foreach ($byParent[$parentKey] ?? [] as $comment) {
            $tree[] = [
                'comment'  => $comment,
                'children' => $this->buildTree($byParent, $comment->getId()),
            ];
        }
        return $tree;
    }
}