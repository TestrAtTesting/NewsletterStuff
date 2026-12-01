<?php
namespace Domain;

interface ArticleStorage{
        public function createArticle($article);
        public function findArticle($id);
        public function findArticleViaUrl($url);
        public function updateArticle($article);
        public function deleteArticle($article);
}