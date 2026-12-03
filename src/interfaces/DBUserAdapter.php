<?php
namespace Interfaces;

use Domain\User;
use Domain\UserStorage;

class DBUserAdapter implements UserStorage
{
    public function __construct(private DBAccess $db) {}

    public function createUser($user): User
    {
        $this->db->execute(
            'INSERT INTO users (name, email, password, isAdmin) VALUES (?, ?, ?, ?)',
            [$user->name, $user->email, $user->password, $user->isAdmin ? 1 : 0]
        );
        $user->id = $this->db->lastInsertId();
        return $user;
    }

    public function findUserViaEmail($email): ?User
    {
        $rows = $this->db->select('SELECT * FROM users WHERE email = ?', [$email]);
        return $rows != [] ? $this->hydrate($rows[0]) : null;
    }

    public function findUser($id): ?User
    {
        $rows = $this->db->select('SELECT * FROM users WHERE ID = ?', [$id]);
        return $rows != [] ? $this->hydrate($rows[0]) : null;
    }

    public function updateUser($user){}
    public function deleteUser($user){
        $id = $user->getId();
        $this->db->execute('DELETE FROM users WHERE id = ?', [$id]);
    }

    private function hydrate(array $row): User
    {
        return new User(
            (int) $row['ID'], // В вашей схеме поле называется ID (заглавные)
            $row['name'],
            $row['email'],
            $row['password'],
            (bool) $row['isAdmin']
        );
    }
}