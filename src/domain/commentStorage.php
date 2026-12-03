<?php
namespace Domain;

interface CommentStorage
{
    public function createComment(Comment $comment): Comment;
    public function findComment(int $id): ?Comment;
    public function findByArticleId(int $articleId): array;
    public function updateComment(Comment $comment): void;
    public function deleteComment(Comment $comment): void;
}