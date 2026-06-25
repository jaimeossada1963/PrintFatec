<?php

declare(strict_types=1);

namespace App\Security;

use RuntimeException;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function validate(?string $token): void
    {
        if (!is_string($token) || !hash_equals(self::token(), $token)) {
            http_response_code(419);
            throw new RuntimeException('Token CSRF inválido ou expirado.');
        }
    }
}

