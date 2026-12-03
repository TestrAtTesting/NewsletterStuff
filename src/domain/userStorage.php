<?php
namespace Domain;
    interface UserStorage{
        public function createUser($user);
        public function findUser($id);
        public function findUserViaEmail($email);
        public function updateUser($user);
        public function deleteUser($user);
    }
?>