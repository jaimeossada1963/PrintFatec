<h1 class="h3 mb-2">Bem-vindo</h1>
<p class="text-body-secondary mb-4">Entre para gerenciar suas impressões acadêmicas.</p>
<form method="post" action="<?= e(url('/login')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input id="email" name="email" type="email" class="form-control form-control-lg" autocomplete="username" required autofocus>
    </div>
    <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <input id="senha" name="senha" type="password" class="form-control form-control-lg" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary btn-lg w-100">Entrar</button>
    <a class="d-block text-center mt-3" href="<?= e(url('/recuperar-senha')) ?>">Esqueci minha senha</a>
</form>

