<?php

namespace App\Application;

final class Catalog
{
    public function __construct(
        private UserStore $users,
        private ReviewStore $reviews,
    ) {
    }

    public function users(string $method, ?int $id, array $data = []): array
    {
        if ($method === 'GET') {
            if ($id === null) {
                return $this->result(200, 'Список пользователей', $this->users->all());
            }

            $user = $this->users->find($id);

            return $user
                ? $this->result(200, 'Пользователь найден', $user)
                : $this->result(404, 'Пользователь не найден');
        }

        if (in_array($method, ['PUT', 'DELETE'], true) && $id === null) {
            return $this->result(400, 'id обязателен для указания');
        }
        if ($method === 'DELETE') {
            return $this->users->delete($id)
                ? $this->result(200, 'Пользователь удален')
                : $this->result(404, 'Пользователь не найден');
        }

        if (!in_array($method, ['POST', 'PUT'], true)) {
            return $this->result(405, 'Method not allowed');
        }

        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        if (empty($name) || empty($email) || !is_scalar($name) || !is_scalar($email)) {
            return $this->result(400, 'Поля name и email обязательны для заполнения');
        }
        if ($method === 'PUT' && !$this->users->find($id)) {
            return $this->result(404, "Пользователь с id = {$id} не найден");
        }
        try {
            if ($method === 'POST') {
                $newId = $this->users->create($name, $email);

                return $this->result(201, 'Пользователь создан', ['id' => $newId]);
            }

            $this->users->update($id, $name, $email);

            return $this->result(200, 'Пользователь обновлен');
        } catch (WriteFailure $e) {
            if ($method === 'POST') {
                return $e->constraint
                    ? $this->result(409, 'Пользователь с таким email уже существует')
                    : $this->result(500, 'Ошибка при создании пользователя');
            }

            return $e->constraint
                ? $this->result(409, 'Email уже занят другим пользователем')
                : $this->result(500, 'Ошибка при редактировании пользователя');
        }
    }

    public function reviews(string $method, ?int $id, array $data = [], ?int $userId = null): array
    {
        if ($method === 'GET') {
            if ($id !== null) {
                $review = $this->reviews->find($id);

                return $review
                    ? $this->result(200, 'Отзыв найден', $review)
                    : $this->result(404, 'Отзыв не найден');
            }

            if ($userId !== null && !$this->users->find($userId)) {
                return $this->result(404, 'Пользователь с данным id не найден');
            }

            $message = $userId === null ? 'Список отзывов' : 'Отзывы пользователя';

            return $this->result(200, $message, $this->reviews->all($userId));
        }

        if (in_array($method, ['PUT', 'DELETE'], true) && $id === null) {
            return $this->result(400, 'Не указан id отзыва');
        }

        if ($method === 'DELETE') {
            return $this->reviews->delete($id)
                ? $this->result(200, 'Отзыв удален')
                : $this->result(404, 'Отзыв не найден');
        }

        if (!in_array($method, ['POST', 'PUT'], true)) {
            return $this->result(405, 'Method not allowed');
        }

        $author = $data['user_id'] ?? null;
        $comment = is_string($data['comment'] ?? null) ? trim($data['comment']) : '';
        if ($method === 'POST' && (!is_scalar($author) || !isset($data['rating']) || $comment === '')) {
            return $this->result(400, 'Поля user_id, rating, comment обязательны');
        }
        if (!isset($data['rating'], $data['comment'])) {
            return $this->result(400, 'Не переданы обязательные поля rating, comment');
        }

        $rating = is_scalar($data['rating']) ? (int)$data['rating'] : 0;
        if ($rating < 1 || $rating > 5) {
            $message = $method === 'POST'
                ? 'Рейтинг должен быть целым числом от 1 до 5'
                : 'Рейтинг должен быть от 1 до 5';

            return $this->result(400, $message);
        }

        if ($comment === '') {
            return $this->result(400, 'Комментарий не может быть пустым');
        }

        if ($method === 'PUT') {
            if (!$this->reviews->find($id)) {
                return $this->result(404, 'Отзыв не найден');
            }

            $this->reviews->update($id, $rating, $comment);

            return $this->result(200, 'Отзыв успешно обновлен');
        }

        try {
            $newId = $this->reviews->create($author, $rating, $comment);

            return $this->result(201, 'Отзыв успешно добавлен', ['id' => $newId]);
        } catch (WriteFailure $e) {
            return $e->constraint
                ? $this->result(404, 'Пользователь с указанным user_id не существует')
                : $this->result(500, 'Ошибка при сохранении отзыва');
        }
    }

    private function result(int $code, string $message, ?array $data = null): array
    {
        $result = ['code' => $code, 'message' => $message];

        if ($data !== null) {
            $result['data'] = $data;
        }

        return $result;
    }
}
