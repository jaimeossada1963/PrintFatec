<?php

declare(strict_types=1);

namespace App\Core;

use App\Security\Auth;
use App\Security\Csrf;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        $base = (require BASE_PATH . '/config/app.php')['url'];
        header('Location: ' . $base . $path);
        exit;
    }

    protected function requireAuth(?string $profile = null): void
    {
        Auth::requireLogin();
        if ($profile !== null) {
            Auth::requireProfile($profile);
        }
    }

    protected function validateCsrf(): void
    {
        Csrf::validate($_POST['_token'] ?? null);
    }
}

