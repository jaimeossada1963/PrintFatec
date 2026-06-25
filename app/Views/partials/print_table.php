<div class="table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Documento</th><th>Impressora</th><?php if (isset($impressoes[0]['usuario'])): ?><th>Usuário</th><?php endif; ?><th>Folhas</th><th>Data</th></tr></thead>
        <tbody>
        <?php foreach ($impressoes as $item): ?>
            <tr>
                <td><?= e($item['nome_documento']) ?></td>
                <td><?= e($item['impressora']) ?></td>
                <?php if (isset($item['usuario'])): ?><td><?= e($item['usuario']) ?></td><?php endif; ?>
                <td><?= e($item['total_folhas']) ?></td>
                <td><?= e(date('d/m/Y H:i', strtotime($item['impresso_em']))) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$impressoes): ?><tr><td colspan="5" class="text-center text-body-secondary py-4">Nenhuma impressão registrada.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

