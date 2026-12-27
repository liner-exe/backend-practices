<?php

namespace App\Application;

interface ReviewStore
{
    public function all(?int $userId): array;

    public function find(int $id): ?array;

    public function create(mixed $userId, int $rating, string $comment): int;

    public function update(int $id, int $rating, string $comment): void;

    public function delete(int $id): bool;
}
