<?php
class User
{
    private int $id;
    private string $email;
    private string $password;
    private string $name;
    private bool $isAdmin;

    public function __construct(
        $id,
        $email,
        $password,
        $name,
        $isAdmin = false
    ) {
        if ($id === null) {
            throw new \InvalidArgumentException('User id cannot be empty');
        }
        if ($email === null) {
            throw new \InvalidArgumentException('Email cannot be empty');
        }
        $len = mb_strlen(trim($name));
        if ($len < 2 || $len > 50) {
            throw new \InvalidArgumentException('Display name must be 2–50 characters');
        }
        if ($password === '') {
            throw new \InvalidArgumentException('Password cannot be empty');
        }
    }
}