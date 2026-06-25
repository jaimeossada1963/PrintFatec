<?php use App\Security\Auth; ?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>PrintFatec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <?php require BASE_PATH . '/app/Views/partials/sidebar.php'; ?>
    <div class="main-area">
        <header class="topbar px-3 px-lg-4">
            <button class="btn btn-light d-lg-none" id="sidebarToggle" aria-label="Abrir menu">☰</button>
            <div class="ms-auto d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary" id="themeToggle" type="button" aria-label="Alternar tema">◐</button>
                <div class="text-end lh-sm">
                    <strong class="d-block"><?= e(Auth::user()['nome']) ?></strong>
                    <small class="text-body-secondary text-capitalize"><?= e(Auth::user()['perfil']) ?></small>
                </div>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger">Sair</button>
                </form>
            </div>
        </header>
        <main class="content p-3 p-lg-4">
            <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('/assets/js/app.js')) ?>"></script>
</body>
</html>

