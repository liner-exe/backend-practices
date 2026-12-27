<?php

namespace App\Infrastructure;

use finfo;
use RuntimeException;
use Throwable;

final class PdfDocuments
{
    public function __construct(private Queries $db, private string $directory)
    {
    }

    public function all(): array
    {
        return $this->db->run('SELECT * FROM pdf_files ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $file = $this->db->run(
            'SELECT original_name, stored_name FROM pdf_files WHERE id = ?',
            [$id],
        )->fetch();

        return $file ?: null;
    }

    public function path(string $storedName): string
    {
        return $this->directory . '/' . basename($storedName);
    }

    public function upload(array $file, string $login): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Ошибка при передаче файла на сервер.');
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file($file['tmp_name']) !== 'application/pdf') {
            throw new RuntimeException('Разрешена загрузка только файлов формата PDF!');
        }
        if (!is_dir($this->directory) && !@mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException('Не удалось создать директорию uploads.');
        }
        $original = basename($file['name']);
        $stored = bin2hex(random_bytes(16)) . '.pdf';
        $path = $this->path($stored);
        if (!move_uploaded_file($file['tmp_name'], $path)) {
            throw new RuntimeException('Не удалось сохранить файл в директорию uploads.');
        }
        try {
            $this->db->run(
                'INSERT INTO pdf_files (original_name, stored_name, uploaded_by) VALUES (?, ?, ?)',
                [$original, $stored, $login !== '' ? $login : 'Гость'],
            );
        } catch (Throwable $exception) {
            unlink($path);
            throw new RuntimeException('Не удалось сохранить сведения о документе.', 0, $exception);
        }
        return $original;
    }
}
