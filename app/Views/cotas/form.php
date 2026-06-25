<?php $editing = $cota !== null; ?>
<div class="page-heading"><div><h1 class="h3"><?= $editing ? 'Editar cota' : 'Nova cota' ?></h1><p>Defina o período e o limite de impressão.</p></div></div>
<form method="post" action="<?= e($editing ? url("/cotas/{$cota['id']}") : url('/cotas')) ?>" class="card panel"><div class="card-body row g-3">
<?= csrf_field() ?>
<div class="col-md-6"><label class="form-label">Professor</label><select class="form-select" name="usuario_id" required><option value="">Selecione</option><?php foreach ($professores as $professor): ?><option value="<?= e($professor['id']) ?>" <?= (int)($cota['usuario_id'] ?? 0) === (int)$professor['id'] ? 'selected' : '' ?>><?= e($professor['nome']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Início</label><input class="form-control" type="date" name="periodo_inicio" required value="<?= e($cota['periodo_inicio'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Fim</label><input class="form-control" type="date" name="periodo_fim" required value="<?= e($cota['periodo_fim'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Quantidade total</label><input class="form-control" type="number" min="0" name="quantidade_total" required value="<?= e($cota['quantidade_total'] ?? 0) ?>"></div>
<div class="col-md-4"><label class="form-label">Quantidade utilizada</label><input class="form-control" type="number" min="0" name="quantidade_utilizada" required value="<?= e($cota['quantidade_utilizada'] ?? 0) ?>"></div>
<div class="col-md-4"><label class="form-label">Observação</label><input class="form-control" name="observacao" value="<?= e($cota['observacao'] ?? '') ?>"></div>
</div><div class="card-footer bg-transparent text-end"><a class="btn btn-light" href="<?= e(url('/cotas')) ?>">Cancelar</a> <button class="btn btn-primary">Salvar</button></div></form>

