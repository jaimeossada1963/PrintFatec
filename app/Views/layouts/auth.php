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
<body class="auth-page">
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="auth-card card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5">
            <a href="<?= e(url('/login')) ?>" class="brand text-decoration-none d-inline-flex align-items-center gap-2 mb-4">
                <span class="brand-mark">PF</span><strong>PrintFatec</strong>
            </a>
            <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
            <?= $content ?>
        </div>
    </div>
</main>
</body>
</html>

