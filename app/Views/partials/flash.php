<?php

use App\Core\Session;

foreach (['sucesso' => 'success', 'erro' => 'danger'] as $key => $class):
    $message = Session::flash($key);
    if ($message):
?>
    <div class="alert alert-<?= $class ?> alert-dismissible fade show" role="alert">
        <?= e($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
<?php endif; endforeach; ?>

