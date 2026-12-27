<?php

namespace App\View;

final class PhpView
{
    public function render(string $template, array $variables): void
    {
        extract($variables, EXTR_SKIP);
        require __DIR__ . '/' . $template . '.php';
    }

    public static function reason(int $code): string
    {
        return match ($code) {
            200 => 'OK',
            201 => 'Created',
            400 => 'Bad Request',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            409 => 'Conflict',
            500 => 'Internal Server Error',
            default => "Unknown Error ($code)",
        };
    }
}
