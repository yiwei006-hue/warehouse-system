<?php

declare(strict_types=1);

final class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo "View not found: " . e($view);
            exit;
        }

        extract($data, EXTR_SKIP);
        $layoutFile = __DIR__ . '/../views/layout.php';
        require $layoutFile;
    }

    public static function partial(string $partial, array $data = []): void
    {
        $file = __DIR__ . '/../views/partials/' . $partial . '.php';
        if (!file_exists($file)) return;
        extract($data, EXTR_SKIP);
        require $file;
    }
}

