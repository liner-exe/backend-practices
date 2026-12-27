<?php

namespace App\Infrastructure;

use App\Application\ReviewStore;

final class PdoReviews implements ReviewStore
{
    private const SELECT = '
        SELECT r.id, r.user_id, u.name AS author_name, r.rating, r.comment
        FROM reviews r
        JOIN users u ON r.user_id = u.id';

    public function __construct(private Queries $db)
    {
    }

    public function all(?int $userId): array
    {
        return $userId === null
            ? $this->db->run(self::SELECT . ' ORDER BY r.id')->fetchAll()
            : $this->db->run(self::SELECT . ' WHERE r.user_id = ?', [$userId])->fetchAll();
    }

    public function find(int $id): ?array
    {
        $row = $this->db->run(self::SELECT . ' WHERE r.id = ?', [$id])->fetch();

        return $row ?: null;
    }

    public function create(mixed $userId, int $rating, string $comment): int
    {
        $this->db->write(
            'INSERT INTO reviews (user_id, rating, comment) VALUES (?, ?, ?)',
            [$userId, $rating, $comment],
        );

        return $this->db->lastId();
    }

    public function update(int $id, int $rating, string $comment): void
    {
        $this->db->run('UPDATE reviews SET rating = ?, comment = ? WHERE id = ?', [$rating, $comment, $id]);
    }

    public function delete(int $id): bool
    {
        return $this->db->run('DELETE FROM reviews WHERE id = ?', [$id])->rowCount() > 0;
    }
}
