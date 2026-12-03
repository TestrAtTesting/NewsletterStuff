<?php
namespace Interfaces;

interface DBAccess
{
    public function connect(): void;
    
    public function getConnection(): \PDO;
    
    public function select(string $sql, array $params = []): array;
    
    public function execute(string $sql, array $params = []): int;
    
    public function lastInsertId(): int;
}