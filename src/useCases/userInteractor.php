<?php
namespace UseCases;

use Domain\User;
use Domain\UserStorage;

class UserInteractor
{
    public function __construct(private UserStorage $userStorage) {}

    public function login(string $email, string $password): User
    {
        $row = $this->userStorage->findUserViaEmail(trim($email));

        if ($row == null || !hash_equals($row['password'], $password)) {
            throw new \DomainException('Неверный логин или пароль');
        }

        return new User($row['id'], $row['email'], $row['password'], $row['name'], $row['isAdmin']);
    }

    public function register(string $name, string $email, string $password): User
    {
        $name  = trim($name);
        $login = trim($email);

        if ($name == '' || $login == '' || $password == '') {
            throw new \DomainException('Все поля обязательны');
        }
        if ($this->userStorage->findUserViaEmail($email) != null) {
            throw new \DomainException('Пользователь с таким логином уже существует');
        }
        if (strlen($name) < 2 || strlen($name) > 50) {
            throw new \DomainException('Длина имени должна быть между 2 и 50');
        }
        

        $user = new User(id: 0, email: $email, password: $password, name: $name);
        return $this->userStorage->createUser($user);
    }

    public function attemptSessionLogin(string $login, string $password): ?User
    {
        try {
            return $this->login($login, $password);
        } catch (\DomainException) {
            return null;
        }
    }
}