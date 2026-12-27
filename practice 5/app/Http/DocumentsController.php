<?php

namespace App\Http;

use App\Infrastructure\PdfDocuments;
use App\View\PhpView;
use RuntimeException;

final class DocumentsController
{
    public function __construct(private PdfDocuments $documents, private PhpView $view)
    {
    }

    public function page(array $params): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
            try {
                $original = $this->documents->upload($_FILES['pdf_file'], $params['prefs']['login']);
                $_SESSION['pdf_status'] = ["Файл «{$original}» успешно сохранён на сервере.", false];
            } catch (RuntimeException $error) {
                $_SESSION['pdf_status'] = [$error->getMessage(), true];
            }
            header('Location: documents.php');
            return;
        }
        [$statusMsg, $isError] = $_SESSION['pdf_status'] ?? ['', false];
        unset($_SESSION['pdf_status']);
        $this->view->render('documents', $params + compact('statusMsg', 'isError') + [
            'content' => $params['prefs']['t']['documents'],
            'files' => $this->documents->all(),
        ]);
    }

    public function download(int $id): void
    {
        if ($id <= 0) {
            http_response_code(400);
            echo 'Некорректный ID документа.';
            return;
        }
        $file = $this->documents->find($id);
        if ($file === null) {
            http_response_code(404);
            echo 'Документ не найден в базе данных.';
            return;
        }
        $path = $this->documents->path($file['stored_name']);
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Файл отсутствует на диске сервера.';
            return;
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . rawurlencode($file['original_name']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
