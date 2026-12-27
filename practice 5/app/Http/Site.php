<?php

namespace App\Http;

use App\Application\Catalog;
use App\Application\OrderStatistics;
use App\Infrastructure\OrderFixtures;
use App\Infrastructure\PdoReviews;
use App\Infrastructure\PdoSessionHandler;
use App\Infrastructure\PdoUsers;
use App\Infrastructure\PdfDocuments;
use App\Infrastructure\Queries;
use App\Infrastructure\ChartRenderer;
use App\View\PhpView;
use PDO;

final class Site
{
    private ?PDO $pdo = null;
    private PhpView $view;
    private Preferences $preferences;

    public function __construct(private string $root)
    {
        $this->view = new PhpView();
        $this->preferences = new Preferences();
    }

    public function page(string $page): void
    {
        if ($page === 'chart') {
            $type = $_GET['type'] ?? '';
            if (!in_array($type, ['bar', 'line', 'pie'], true)) {
                http_response_code(404);
                return;
            }
            $lang = ($_GET['lang'] ?? '') === 'en' ? 'en' : 'ru';
            $renderer = new ChartRenderer($this->root);
            header('Content-Type: image/png');
            imagepng($renderer->render($type, $this->statistics(), $lang));
            return;
        }

        if ($page === 'download_pdf') {
            $controller = new DocumentsController($this->documents(), $this->view);
            $controller->download((int)($_GET['id'] ?? 0));
            return;
        }

        session_set_save_handler(new PdoSessionHandler($this->database()), true);
        session_start();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_prefs') {
            $this->preferences->save('/' . $page . '.php');
        }
        $prefs = $this->preferences->getUserPreferences();
        $params = [
            'preferences' => $this->preferences,
            'prefs' => $prefs,
            'currentLang' => $prefs['lang'],
        ];

        match ($page) {
            'users', 'reviews' => (new CatalogController($this->catalog(), $this->view))->page($page, $params),
            'documents' => (new DocumentsController($this->documents(), $this->view))->page($params),
            'statistics' => $this->view->render($page, $params + ['statistics' => $this->statistics()]),
            'delivery' => $this->view->render($page, $params + ['content' => $prefs['t']['delivery']]),
            'contacts' => $this->contacts($params, $prefs['t']['contacts']),
        };
    }

    public function api(string $resource): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $method = $_SERVER['REQUEST_METHOD'];
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
        $payload = json_decode(file_get_contents('php://input'), true);
        $payload = is_array($payload) ? $payload : [];
        $catalog = $this->catalog();
        $result = $resource === 'users'
            ? $catalog->users($method, $id, $payload)
            : $catalog->reviews($method, $id, $payload, $userId);

        http_response_code($result['code']);
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    private function contacts(array $params, array $content): void
    {
        $contacts = [
            'phone' => '8 (800) 555-35-35',
            'email' => 'support@marketplace.local',
            'hours' => $content['hours_value'],
            'office' => $content['address'],
        ];

        $details = [
            'company' => $content['company_name'],
            'registration' => '1234567890123',
            'tax' => '7701234567 / 770101001',
            'bank' => $content['bank_name'],
            'account' => '40702810900000001234',
            'correspondent' => '30101810400000000225',
            'bank_code' => '044525225',
        ];

        $this->view->render('contacts', $params + compact('content', 'contacts', 'details'));
    }

    private function catalog(): Catalog
    {
        $queries = new Queries($this->database());
        return new Catalog(new PdoUsers($queries), new PdoReviews($queries));
    }

    private function documents(): PdfDocuments
    {
        return new PdfDocuments(new Queries($this->database()), $this->root . '/var/uploads');
    }

    private function statistics(): array
    {
        $orders = new OrderFixtures($this->root . '/data/orders.json');
        return (new OrderStatistics())->summarize($orders->all());
    }

    private function database(): PDO
    {
        if ($this->pdo === null) {
            $host = getenv('MYSQL_HOST') ?: (getenv('MYSQL_DB_HOST') ?: 'db');
            $name = getenv('MYSQL_DATABASE') ?: 'my_db';
            $dsn = getenv('APP_DSN') ?: "mysql:host={$host};dbname={$name};charset=utf8mb4";
            $user = getenv('MYSQL_USER') ?: 'user';
            $password = getenv('MYSQL_PASSWORD') ?: '12345';

            $this->pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            if ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                $this->pdo->exec('PRAGMA foreign_keys = ON');
            }
        }
        return $this->pdo;
    }
}
