<?php

declare(strict_types=1);

namespace MaxServ\Core\Database;

use PDO;

readonly class Connection
{
    private PDO $pdo;

    public function __construct(
        string $host,
        string $user,
        string $password,
        string $database
    ) {
        $this->pdo = new PDO(
            "mysql:host=$host;dbname=$database;charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
