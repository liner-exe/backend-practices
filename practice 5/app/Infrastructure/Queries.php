<?php

namespace App\Infrastructure;

use App\Application\WriteFailure;
use PDO;
use PDOException;
use PDOStatement;

final class Queries
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(string $sql, array $values = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);
        return $statement;
    }

    public function write(string $sql, array $values): void
    {
        try {
            $this->run($sql, $values);
        } catch (PDOException $e) {
            throw new WriteFailure($e->getCode() === '23000', $e);
        }
    }

    public function lastId(): int
    {
        return (int)$this->pdo->lastInsertId();
    }
}
