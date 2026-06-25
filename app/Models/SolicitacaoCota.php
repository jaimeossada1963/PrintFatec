<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class SolicitacaoCota extends Model
{
    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM solicitacoes_cota WHERE usuario_id = :usuario_id ORDER BY criada_em DESC'
        );
        $statement->execute(['usuario_id' => $userId]);
        return $statement->fetchAll();
    }

    public function create(int $userId, int $quantity, string $reason): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO solicitacoes_cota (usuario_id, quantidade_solicitada, justificativa)
             VALUES (:usuario_id, :quantidade, :justificativa) RETURNING id'
        );
        $statement->execute(['usuario_id' => $userId, 'quantidade' => $quantity, 'justificativa' => trim($reason)]);
        return (int) $statement->fetchColumn();
    }
}

