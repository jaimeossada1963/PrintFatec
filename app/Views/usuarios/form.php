<?php $editing = $usuario !== null; ?>
<div class="page-heading"><div><h1 class="h3"><?= $editing ? 'Editar usuário' : 'Novo usuário' ?></h1><p>Dados de acesso e perfil do usuário.</p></div></div>
<form method="post" action="<?= e($editing ? url("/usuarios/{$usuario['id']}") : url('/usuarios')) ?>" class="card panel">
<div class="card-body row g-3">
<?= csrf_field() ?>
<div class="col-md-7"><label class="form-label">Nome</label><input class="form-control" name="nome" maxlength="120" required value="<?= e($usuario['nome'] ?? '') ?>"></div>
<div class="col-md-5"><label class="form-label">Perfil</label><select class="form-select" name="perfil_id" required><option value="">Selecione</option><?php foreach ($perfis as $perfil): ?><option value="<?= e($perfil['id']) ?>" <?= (int)($usuario['perfil_id'] ?? 0) === (int)$perfil['id'] ? 'selected' : '' ?>><?= e(ucfirst($perfil['nome'])) ?></option><?php endforeach; ?></select></div>
<div class="col-md-7"><label class="form-label">E-mail</label><input class="form-control" name="email" type="email" maxlength="180" required value="<?= e($usuario['email'] ?? '') ?>"></div>
<div class="col-md-5"><label class="form-label">Senha <?= $editing ? '(deixe vazia para manter)' : '' ?></label><input class="form-control" name="senha" type="password" minlength="8" <?= $editing ? '' : 'required' ?>></div>
<div class="col-12"><div class="form-check form-switch"><input class="form-check-input" name="ativo" type="checkbox" id="ativo" <?= !isset($usuario['ativo']) || $usuario['ativo'] ? 'checked' : '' ?>><label class="form-check-label" for="ativo">Usuário ativo</label></div></div>
</div><div class="card-footer bg-transparent d-flex gap-2 justify-content-end"><a class="btn btn-light" href="<?= e(url('/usuarios')) ?>">Cancelar</a><button class="btn btn-primary">Salvar</button></div>
</form>

