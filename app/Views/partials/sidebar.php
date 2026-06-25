<?php

use App\Security\Auth;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$admin = Auth::user()['perfil'] === 'administrador';
$active = static fn(string $needle): string => str_contains($path, $needle) ? 'active' : '';
?>
<aside class="sidebar" id="sidebar">
    <a href="<?= e(url('/')) ?>" class="brand text-decoration-none d-flex align-items-center gap-2 px-3 py-4">
        <span class="brand-mark">PF</span><strong>PrintFatec</strong>
    </a>
    <nav class="nav flex-column px-2 gap-1">
        <a class="nav-link <?= $path === parse_url(url('/'), PHP_URL_PATH) ? 'active' : '' ?>" href="<?= e(url('/')) ?>">Visão geral</a>
        <?php if ($admin): ?>
            <a class="nav-link <?= $active('/usuarios') ?>" href="<?= e(url('/usuarios')) ?>">Usuários</a>
            <a class="nav-link <?= $active('/impressoras') ?>" href="<?= e(url('/impressoras')) ?>">Impressoras</a>
        <?php endif; ?>
        <a class="nav-link <?= $active('/cotas') ?>" href="<?= e(url('/cotas')) ?>">Cotas</a>
        <?php if (!$admin): ?>
            <a class="nav-link <?= $active('/solicitacoes') ?>" href="<?= e(url('/solicitacoes')) ?>">Solicitações</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer p-3 mt-auto">
        <small>Gestão acadêmica de impressão</small>
    </div>
</aside>

