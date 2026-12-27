<?php

namespace App\Infrastructure;

use App\Application\UserStore;

final class PdoUsers implements UserStore
{
    public function __construct(private Queries $db)
    {
    }

    public function all(): array
    {
        return $this->db->run('SELECT * FROM users')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $row = $this->db->run('SELECT * FROM users WHERE id = ?', [$id])->fetch();

        return $row ?: null;
    }

    public function create(mixed $name, mixed $email): int
    {
        $this->db->write('INSERT INTO users (name, email) VALUES (?, ?)', [$name, $email]);

        return $this->db->lastId();
    }

    public function update(int $id, mixed $name, mixed $email): void
    {
        $this->db->write('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name, $email, $id]);
    }

    public function delete(int $id): bool
    {
        return $this->db->run('DELETE FROM users WHERE id = ?', [$id])->rowCount() > 0;
    }
}
