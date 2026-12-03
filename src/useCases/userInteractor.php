<?php
    namespace UseCases;
    use Domain\UserStorage;
    class UserInteractor{
        private UserStorage $userStorage;
        public function register($email, $password){}
        public function login($email, $password){}
    }
?>