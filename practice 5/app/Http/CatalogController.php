<?php

namespace App\Http;

use App\Application\Catalog;
use App\View\PhpView;

final class CatalogController
{
    public function __construct(private Catalog $catalog, private PhpView $view)
    {
    }

    public function page(string $resource, array $params): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->submit($resource);
        }
        $list = $this->catalog->$resource('GET', null);
        $flash = $_SESSION['flash'] ?? $list;
        unset($_SESSION['flash']);

        $edit = null;
        if (isset($_GET['edit_id'])) {
            $edit = $this->catalog->$resource('GET', (int)$_GET['edit_id'])['data'] ?? null;
        }
        $this->view->render($resource, $params + [
            $resource => $list['data'],
            $resource === 'users' ? 'edit_user' : 'edit_review' => $edit,
            'code' => $flash['code'],
            'message' => $flash['message'],
            'content' => $params['prefs']['t'][$resource],
            'dialogs' => $params['prefs']['t']['dialogs'],
        ]);
    }

    private function submit(string $resource): void
    {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'delete' && $id > 0) {
            $_SESSION['flash'] = $this->catalog->$resource('DELETE', $id);
        } elseif (in_array($action, ['create', 'update'], true)) {
            $fields = match ($resource) {
                'users' => ['name', 'email'],
                'reviews' => $action === 'create' ? ['user_id', 'rating', 'comment'] : ['rating', 'comment'],
            };
            $values = [];
            foreach ($fields as $field) {
                $value = $_POST[$field] ?? '';
                $values[$field] = is_string($value) ? trim($value) : '';
            }
            if (!in_array('', $values, true) && ($action === 'create' || $id > 0)) {
                $method = $action === 'create' ? 'POST' : 'PUT';
                $_SESSION['flash'] = $this->catalog->$resource($method, $id, $values);
            }
        } else {
            return;
        }
        header('Location: ' . $resource . '.php');
        exit;
    }
}
