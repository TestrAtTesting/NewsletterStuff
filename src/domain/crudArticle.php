<?php
    interface CrudArticle{
        public function createArticle($id){}
        public function findArticle($id){}
        public function updateArticle($id){}
        public function deleteArticle($id){}
    }
?>