<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Security\Auth;
use App\Services\DashboardService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $service = new DashboardService();
        $profile = Auth::user()['perfil'];
        $data = $profile === 'administrador' ? $service->admin() : $service->professor((int) Auth::id());
        $this->view('dashboard/' . ($profile === 'administrador' ? 'admin' : 'professor'), $data);
    }
}

