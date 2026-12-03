<?php
namespace UseCases;

use Domain\Comment;
use Domain\CommentStorage;
use Domain\UserStorage;

class CommentInteractor
{
    public function __construct(
        private CommentStorage $commentStorage,
        private UserStorage $userStorage
    ) {}

    public function addComment(int $articleId, int $authorId, ?int $parentId, string $content): Comment
    {
        if (trim($content) == '') {
            throw new \Exception("Comment cannot be empty");
        }

        $user = $this->userStorage->findUser($authorId);
        if ($user == null) {
            throw new \Exception("User not found");
        }

        $comment = new Comment(
            0,
            $articleId,
            $authorId,
            $user->name,
            $parentId,
            $content,
            date('Y-m-d H:i:s')
        );

        return $this->commentStorage->createComment($comment);
    }
}