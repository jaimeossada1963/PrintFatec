<div class="page-heading"><div><h1 class="h3">Usuários</h1><p>Gerencie administradores e professores.</p></div><a class="btn btn-primary" href="<?= e(url('/usuarios/novo')) ?>">Novo usuário</a></div>
<div class="card panel"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
<tbody>
<?php foreach ($usuarios as $item): ?><tr>
    <td><?= e($item['nome']) ?></td><td><?= e($item['email']) ?></td><td class="text-capitalize"><?= e($item['perfil']) ?></td>
    <td><span class="badge text-bg-<?= $item['ativo'] ? 'success' : 'secondary' ?>"><?= $item['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url("/usuarios/{$item['id']}/editar")) ?>">Editar</a>
    <form class="d-inline" method="post" action="<?= e(url("/usuarios/{$item['id']}/excluir")) ?>" data-confirm="Excluir este usuário?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Excluir</button></form></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>

