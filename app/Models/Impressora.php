<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Impressora extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM impressoras ORDER BY nome')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM impressoras WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO impressoras (nome, patrimonio, localizacao, endereco_ip, modelo, status, cups_nome)
             VALUES (:nome, :patrimonio, :localizacao, NULLIF(:endereco_ip, \'\')::inet, :modelo, :status, :cups_nome)
             RETURNING id'
        );
        $statement->execute($data);
        return (int) $statement->fetchColumn();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $this->db->prepare(
            'UPDATE impressoras SET nome=:nome, patrimonio=:patrimonio, localizacao=:localizacao,
             endereco_ip=NULLIF(:endereco_ip, \'\')::inet, modelo=:modelo, status=:status,
             cups_nome=:cups_nome, atualizado_em=CURRENT_TIMESTAMP WHERE id=:id'
        )->execute($data);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM impressoras WHERE id = :id')->execute(['id' => $id]);
    }
}

