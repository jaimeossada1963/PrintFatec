<h1 class="h3 mb-2">Recuperar senha</h1>
<p class="text-body-secondary mb-4">Informe seu e-mail institucional. A resposta é sempre neutra por segurança.</p>
<form method="post" action="<?= e(url('/recuperar-senha')) ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input id="email" name="email" type="email" class="form-control form-control-lg" required>
    </div>
    <button class="btn btn-primary btn-lg w-100">Solicitar recuperação</button>
    <a class="d-block text-center mt-3" href="<?= e(url('/login')) ?>">Voltar ao login</a>
</form>

