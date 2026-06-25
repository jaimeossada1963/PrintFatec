<div class="mb-4"><h1 class="h3 mb-1">Meu painel</h1><p class="text-body-secondary">Acompanhe seu saldo e suas impressões.</p></div>
<div class="row g-3 mb-4">
    <div class="col-md-5"><div class="metric-card featured"><span>Saldo disponível no período</span><strong><?= e($saldo) ?> folhas</strong></div></div>
    <div class="col-md-7 d-flex gap-2 align-items-stretch">
        <a class="quick-action" href="<?= e(url('/cotas')) ?>">Consultar cotas</a>
        <a class="quick-action" href="<?= e(url('/solicitacoes')) ?>">Solicitar cota extra</a>
    </div>
</div>
<div class="card panel"><div class="card-body"><h2 class="h5 mb-3">Histórico recente</h2><?php require BASE_PATH . '/app/Views/partials/print_table.php'; ?></div></div>

