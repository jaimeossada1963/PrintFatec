<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Dashboard administrativo</h1><p class="text-body-secondary mb-0">Resumo operacional da instituição.</p></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="metric-card"><span>Professores ativos</span><strong><?= e($professores) ?></strong></div></div>
    <div class="col-md-4"><div class="metric-card"><span>Impressoras ativas</span><strong><?= e($impressoras) ?></strong></div></div>
    <div class="col-md-4"><div class="metric-card"><span>Folhas utilizadas</span><strong><?= e($utilizadas) ?></strong></div></div>
</div>
<div class="row g-4">
    <div class="col-xl-5">
        <div class="card panel h-100">
            <div class="card-body">
                <h2 class="h5">Consumo mensal</h2>
                <div class="chart-bars mt-4">
                    <?php $max = max(array_map(static fn($item) => (int) $item['total'], $grafico) ?: [1]); ?>
                    <?php foreach ($grafico as $item): ?>
                        <div class="chart-column">
                            <div class="chart-value"><?= e($item['total']) ?></div>
                            <div class="chart-bar" style="height: <?= e(max(6, ((int) $item['total'] / $max) * 150)) ?>px"></div>
                            <small><?= e($item['mes']) ?></small>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$grafico): ?><p class="text-body-secondary">Ainda não há dados de impressão.</p><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card panel">
            <div class="card-body">
                <h2 class="h5 mb-3">Últimas impressões</h2>
                <?php require BASE_PATH . '/app/Views/partials/print_table.php'; ?>
            </div>
        </div>
    </div>
</div>

