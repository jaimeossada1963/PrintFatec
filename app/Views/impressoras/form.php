<?php $editing = $impressora !== null; ?>
<div class="page-heading"><div><h1 class="h3"><?= $editing ? 'Editar impressora' : 'Nova impressora' ?></h1><p>Identificação, rede e fila de impressão.</p></div></div>
<form method="post" action="<?= e($editing ? url("/impressoras/{$impressora['id']}") : url('/impressoras')) ?>" class="card panel"><div class="card-body row g-3">
<?= csrf_field() ?>
<div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="nome" required value="<?= e($impressora['nome'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Patrimônio</label><input class="form-control" name="patrimonio" value="<?= e($impressora['patrimonio'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['ativa','manutencao','inativa'] as $status): ?><option value="<?= $status ?>" <?= ($impressora['status'] ?? 'ativa') === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Localização</label><input class="form-control" name="localizacao" required value="<?= e($impressora['localizacao'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Modelo</label><input class="form-control" name="modelo" value="<?= e($impressora['modelo'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Endereço IP</label><input class="form-control" name="endereco_ip" placeholder="192.168.1.50" value="<?= e($impressora['endereco_ip'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Nome da fila CUPS</label><input class="form-control" name="cups_nome" value="<?= e($impressora['cups_nome'] ?? '') ?>"></div>
</div><div class="card-footer bg-transparent text-end"><a class="btn btn-light" href="<?= e(url('/impressoras')) ?>">Cancelar</a> <button class="btn btn-primary">Salvar</button></div></form>

