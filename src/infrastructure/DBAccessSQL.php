<?php
namespace Infrastructure;

use Interfaces\DBAccess;

class DBAccessSQL implements DBAccess
{
    public \PDO $connection;

    public function __construct(
        private string $dsn,
        private string $user,
        private string $password,
    ) {}

    public function connect(): void
    {
        if (!isset($this->connection)) {
            $this->connection = new \PDO($this->dsn, $this->user, $this->password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
    }

    public function getConnection(): \PDO
    {
        $this->connect();
        return $this->connection;
    }

    public function select(string $sql, array $params = []): array
    {
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int) $this->getConnection()->lastInsertId();
    }
}