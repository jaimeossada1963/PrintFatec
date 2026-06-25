<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Usuario;
use App\Security\Auth;

final class AuthService
{
    public function __construct(
        private readonly Usuario $users = new Usuario(),
        private readonly AuditService $audit = new AuditService()
    ) {
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->users->findForLogin($email);
        if (!$user || !$user['ativo'] || !password_verify($password, $user['senha'])) {
            $this->audit->record('login_falhou', 'usuarios', $user ? (int) $user['id'] : null, ['email' => $email]);
            return false;
        }

        Auth::login($user);
        $this->users->registerLogin((int) $user['id']);
        $this->audit->record('login_sucesso', 'usuarios', (int) $user['id']);
        return true;
    }

    public function requestRecovery(string $email): ?string
    {
        $token = bin2hex(random_bytes(32));
        $stored = $this->users->prepareRecovery(
            $email,
            hash('sha256', $token),
            date('Y-m-d H:i:sP', time() + 3600)
        );
        return $stored ? $token : null;
    }
}

