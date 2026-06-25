<?php

declare(strict_types=1);

namespace App\Security;

use App\Core\Session;

final class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['usuario']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['usuario']['id']) ? (int) $_SESSION['usuario']['id'] : null;
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        $_SESSION['usuario'] = [
            'id' => (int) $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'perfil' => $user['perfil'],
        ];
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('erro', 'Faça login para continuar.');
            header('Location: ' . url('/login'));
            exit;
        }
    }

    public static function requireProfile(string $profile): void
    {
        if ((self::user()['perfil'] ?? null) !== $profile) {
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
}

