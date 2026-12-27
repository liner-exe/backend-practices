<?php

namespace App\Application;

interface UserStore
{
    public function all(): array;

    public function find(int $id): ?array;

    public function create(mixed $name, mixed $email): int;

    public function update(int $id, mixed $name, mixed $email): void;

    public function delete(int $id): bool;
}
