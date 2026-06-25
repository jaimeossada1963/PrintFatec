<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Usuario extends Model
{
    public function all(): array
    {
        return $this->db->query(
            'SELECT u.id, u.nome, u.email, u.ativo, u.ultimo_login_em, p.nome AS perfil
             FROM usuarios u JOIN perfis p ON p.id = u.perfil_id ORDER BY u.nome'
        )->fetchAll();
    }

    public function professors(): array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, u.nome FROM usuarios u JOIN perfis p ON p.id = u.perfil_id
             WHERE p.nome = :perfil AND u.ativo = TRUE ORDER BY u.nome'
        );
        $statement->execute(['perfil' => 'professor']);
        return $statement->fetchAll();
    }

    public function profiles(): array
    {
        return $this->db->query('SELECT id, nome FROM perfis ORDER BY nome')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, perfil_id, nome, email, ativo FROM usuarios WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findForLogin(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, u.nome, u.email, u.senha, u.ativo, p.nome AS perfil
             FROM usuarios u JOIN perfis p ON p.id = u.perfil_id WHERE u.email = :email LIMIT 1'
        );
        $statement->execute(['email' => mb_strtolower(trim($email))]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO usuarios (perfil_id, nome, email, senha, ativo)
             VALUES (:perfil_id, :nome, :email, :senha, :ativo) RETURNING id'
        );
        $statement->execute([
            'perfil_id' => $data['perfil_id'],
            'nome' => trim($data['nome']),
            'email' => mb_strtolower(trim($data['email'])),
            'senha' => password_hash($data['senha'], PASSWORD_DEFAULT),
            'ativo' => $data['ativo'],
        ]);
        return (int) $statement->fetchColumn();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE usuarios SET perfil_id = :perfil_id, nome = :nome, email = :email,
                ativo = :ativo, atualizado_em = CURRENT_TIMESTAMP';
        $params = [
            'id' => $id,
            'perfil_id' => $data['perfil_id'],
            'nome' => trim($data['nome']),
            'email' => mb_strtolower(trim($data['email'])),
            'ativo' => $data['ativo'],
        ];
        if (!empty($data['senha'])) {
            $sql .= ', senha = :senha';
            $params['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
        }
        $sql .= ' WHERE id = :id';
        $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM usuarios WHERE id = :id')->execute(['id' => $id]);
    }

    public function registerLogin(int $id): void
    {
        $this->db->prepare('UPDATE usuarios SET ultimo_login_em = CURRENT_TIMESTAMP WHERE id = :id')->execute(['id' => $id]);
    }

    public function prepareRecovery(string $email, string $hash, string $expiration): bool
    {
        $statement = $this->db->prepare(
            'UPDATE usuarios SET token_recuperacao_hash = :hash, token_recuperacao_expira_em = :expira
             WHERE email = :email AND ativo = TRUE'
        );
        $statement->execute(['hash' => $hash, 'expira' => $expiration, 'email' => mb_strtolower(trim($email))]);
        return $statement->rowCount() > 0;
    }
}

