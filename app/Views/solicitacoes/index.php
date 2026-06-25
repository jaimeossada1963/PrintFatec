<div class="page-heading"><div><h1 class="h3">Solicitações de cota</h1><p>Peça folhas adicionais e acompanhe a análise.</p></div></div>
<div class="row g-4"><div class="col-lg-5"><form method="post" action="<?= e(url('/solicitacoes')) ?>" class="card panel"><div class="card-body">
<h2 class="h5 mb-3">Nova solicitação</h2><?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Quantidade</label><input class="form-control" name="quantidade" type="number" min="1" required></div>
<div class="mb-3"><label class="form-label">Justificativa</label><textarea class="form-control" name="justificativa" rows="5" minlength="10" required></textarea></div>
<button class="btn btn-primary">Enviar solicitação</button>
</div></form></div><div class="col-lg-7"><div class="card panel"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Data</th><th>Quantidade</th><th>Status</th></tr></thead><tbody>
<?php foreach ($solicitacoes as $item): ?><tr><td><?= e(date('d/m/Y H:i', strtotime($item['criada_em']))) ?></td><td><?= e($item['quantidade_solicitada']) ?></td><td><span class="badge text-bg-<?= $item['status'] === 'aprovada' ? 'success' : ($item['status'] === 'rejeitada' ? 'danger' : 'warning') ?>"><?= e(ucfirst($item['status'])) ?></span></td></tr><?php endforeach; ?>
<?php if (!$solicitacoes): ?><tr><td colspan="3" class="text-center text-body-secondary py-4">Nenhuma solicitação enviada.</td></tr><?php endif; ?>
</tbody></table></div></div></div></div>

