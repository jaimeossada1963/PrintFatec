<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; script-src 'self' https://cdn.jsdelivr.net; font-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; frame-ancestors 'self'; form-action 'self'; base-uri 'self'");

use App\Controllers\AuthController;
use App\Controllers\CotaController;
use App\Controllers\DashboardController;
use App\Controllers\ImpressoraController;
use App\Controllers\SolicitacaoController;
use App\Controllers\UsuarioController;
use App\Core\Router;

$router = new Router();

$router->get('/', [DashboardController::class, 'index']);
$router->get('/login', [AuthController::class, 'form']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/recuperar-senha', [AuthController::class, 'forgotForm']);
$router->post('/recuperar-senha', [AuthController::class, 'forgot']);

foreach ([
    '/usuarios' => UsuarioController::class,
    '/impressoras' => ImpressoraController::class,
    '/cotas' => CotaController::class,
] as $prefix => $controller) {
    $router->get($prefix, [$controller, 'index']);
    $router->get($prefix . '/novo', [$controller, 'create']);
    $router->post($prefix, [$controller, 'store']);
    $router->get($prefix . '/{id}/editar', [$controller, 'edit']);
    $router->post($prefix . '/{id}', [$controller, 'update']);
    $router->post($prefix . '/{id}/excluir', [$controller, 'delete']);
}

$router->get('/solicitacoes', [SolicitacaoController::class, 'index']);
$router->post('/solicitacoes', [SolicitacaoController::class, 'store']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
