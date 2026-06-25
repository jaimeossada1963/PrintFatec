<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Renderiza views isolando variáveis e aplicando um layout.
 */
final class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . '/app/Views/' . $view . '.php';
        $content = (string) ob_get_clean();
        require BASE_PATH . '/app/Views/' . $layout . '.php';
    }
}

