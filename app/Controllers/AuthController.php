<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Security\Auth;
use App\Services\AuditService;
use App\Services\AuthService;

final class AuthController extends Controller
{
    public function form(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }
        $this->view('auth/login', [], 'layouts/auth');
    }

    public function login(): void
    {
        $this->validateCsrf();
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['senha'] ?? '');

        if (!$email || $password === '' || !(new AuthService())->attempt($email, $password)) {
            Session::flash('erro', 'E-mail ou senha inválidos.');
            $this->redirect('/login');
        }
        $this->redirect('/');
    }

    public function logout(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        (new AuditService())->record('logout', 'usuarios', Auth::id());
        Auth::logout();
        $this->redirect('/login');
    }

    public function forgotForm(): void
    {
        $this->view('auth/forgot', [], 'layouts/auth');
    }

    public function forgot(): void
    {
        $this->validateCsrf();
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        if ($email) {
            $token = (new AuthService())->requestRecovery($email);
            if ($token) {
                // Em produção, envie este token por um serviço de e-mail.
                (new AuditService())->record('recuperacao_solicitada', 'usuarios', null, ['email' => $email]);
            }
        }
        Session::flash('sucesso', 'Se o e-mail estiver cadastrado, as instruções serão enviadas.');
        $this->redirect('/recuperar-senha');
    }
}

