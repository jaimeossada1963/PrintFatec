<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

final class DashboardService
{
    public function admin(): array
    {
        $db = Database::connection();
        return [
            'professores' => (int) $db->query(
                "SELECT COUNT(*) FROM usuarios u JOIN perfis p ON p.id=u.perfil_id WHERE p.nome='professor' AND u.ativo=TRUE"
            )->fetchColumn(),
            'impressoras' => (int) $db->query("SELECT COUNT(*) FROM impressoras WHERE status='ativa'")->fetchColumn(),
            'utilizadas' => (int) $db->query('SELECT COALESCE(SUM(quantidade_utilizada), 0) FROM cotas')->fetchColumn(),
            'impressoes' => $db->query(
                'SELECT t.nome_documento, t.total_folhas, t.status, t.impresso_em, u.nome AS usuario, i.nome AS impressora
                 FROM trabalhos_impressao t JOIN usuarios u ON u.id=t.usuario_id
                 JOIN impressoras i ON i.id=t.impressora_id ORDER BY t.impresso_em DESC LIMIT 8'
            )->fetchAll(),
            'grafico' => $db->query(
                "SELECT TO_CHAR(date_trunc('month', impresso_em), 'YYYY-MM') AS mes, SUM(total_folhas) AS total
                 FROM trabalhos_impressao WHERE impresso_em >= CURRENT_DATE - INTERVAL '5 months'
                 GROUP BY date_trunc('month', impresso_em) ORDER BY date_trunc('month', impresso_em)"
            )->fetchAll(),
        ];
    }

    public function professor(int $userId): array
    {
        $db = Database::connection();
        $statement = $db->prepare(
            'SELECT COALESCE(SUM(quantidade_total - quantidade_utilizada), 0)
             FROM cotas WHERE usuario_id=:id AND CURRENT_DATE BETWEEN periodo_inicio AND periodo_fim'
        );
        $statement->execute(['id' => $userId]);
        $balance = (int) $statement->fetchColumn();

        $statement = $db->prepare(
            'SELECT t.nome_documento, t.total_folhas, t.status, t.impresso_em, i.nome AS impressora
             FROM trabalhos_impressao t JOIN impressoras i ON i.id=t.impressora_id
             WHERE t.usuario_id=:id ORDER BY t.impresso_em DESC LIMIT 10'
        );
        $statement->execute(['id' => $userId]);

        return ['saldo' => $balance, 'impressoes' => $statement->fetchAll()];
    }
}
