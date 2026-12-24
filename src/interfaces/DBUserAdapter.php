<?php
namespace Interfaces;

use Domain\UserStorage;

class DBUserAdapter implements UserStorage
{
    public function __construct(private DBAccess $db) {}

    public function existsByLogin(string $login): bool
    {
        return $this->db->select(
            'SELECT 1 FROM users WHERE email = ? LIMIT 1', [$login],
        ) !== [];
    }

    public function findUserViaEmail($email): ?array
    {
        $rows = $this->db->select(
            'SELECT ID AS id, name, email, password, isAdmin
               FROM users WHERE email = ? LIMIT 1',
            [$email],
        );
        if ($rows === []) {
            return null;
        }
        $row = $rows[0];
        $row['id']      = (int)  $row['id'];
        $row['isAdmin'] = (bool) $row['isAdmin'];

        return $row;
    }

    public function createUser($user)
    {
        $this->db->execute(
            'INSERT INTO users (name, email, password, isAdmin) VALUES (?, ?, ?, ?)',
            [$user->getName(), $user->getEmail(), $user->getPassword(), $user->getIsAdmin() ? 1 : 0],
        );

        return $user->withId($this->db->lastInsertId());
    }

    public function findUser($id){
        $rows = $this->db->select(
            'SELECT ID AS id, name, email, password, isAdmin
               FROM users WHERE id = ? LIMIT 1',
            [$id],
        );
        if ($rows === []) {
            return null;
        }
        $row = $rows[0];
        $row['id']      = (int)  $row['id'];
        $row['isAdmin'] = (bool) $row['isAdmin'];
        return $row;
    }

    public function deleteUser($user){
        $this->db->execute(
            'DELETE FROM users WHERE id = (?)',
            [$user->getId()],
        ); 
    }

    public function updateUser($user){
        $this->db->execute(
            'UPDATE users SET
                name = ?,
                email = ?,
                password = ?,
                isAdmin = ?,
            WHERE id = (?)',
            [
                $user->getName(),
                $user->getEmail(),
                $user->getPassword(),
                $user->getIsAdmin(),
                $user->getId()
            ],
        ); 
    }

}