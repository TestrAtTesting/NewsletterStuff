<?php
namespace Domain;
    interface CommentStorage{
        public function createComment($comment);
        public function findComment($id);
        public function updateComment($comment);
        public function deleteComment($comment);
    }
?>