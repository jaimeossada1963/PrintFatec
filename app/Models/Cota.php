<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Cota extends Model
{
    public function all(?int $userId = null): array
    {
        $sql = 'SELECT c.*, u.nome AS usuario, (c.quantidade_total - c.quantidade_utilizada) AS saldo
                FROM cotas c JOIN usuarios u ON u.id = c.usuario_id';
        $params = [];
        if ($userId !== null) {
            $sql .= ' WHERE c.usuario_id = :usuario_id';
            $params['usuario_id'] = $userId;
        }
        $sql .= ' ORDER BY c.periodo_fim DESC, u.nome';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM cotas WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO cotas (usuario_id, periodo_inicio, periodo_fim, quantidade_total, quantidade_utilizada, observacao)
             VALUES (:usuario_id, :periodo_inicio, :periodo_fim, :quantidade_total, :quantidade_utilizada, :observacao)
             RETURNING id'
        );
        $statement->execute($data);
        return (int) $statement->fetchColumn();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $this->db->prepare(
            'UPDATE cotas SET usuario_id=:usuario_id, periodo_inicio=:periodo_inicio, periodo_fim=:periodo_fim,
             quantidade_total=:quantidade_total, quantidade_utilizada=:quantidade_utilizada,
             observacao=:observacao, atualizado_em=CURRENT_TIMESTAMP WHERE id=:id'
        )->execute($data);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM cotas WHERE id = :id')->execute(['id' => $id]);
    }
}

