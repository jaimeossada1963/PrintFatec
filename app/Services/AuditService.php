<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Logger;
use App\Security\Auth;
use Throwable;

final class AuditService
{
    public function record(string $action, ?string $entity = null, ?int $entityId = null, array $data = []): void
    {
        try {
            $statement = Database::connection()->prepare(
                'INSERT INTO logs_auditoria (usuario_id, acao, entidade, entidade_id, dados, endereco_ip, user_agent)
                 VALUES (:usuario_id, :acao, :entidade, :entidade_id, CAST(:dados AS jsonb), NULLIF(:ip, \'\')::inet, :agente)'
            );
            $statement->execute([
                'usuario_id' => Auth::id(),
                'acao' => $action,
                'entidade' => $entity,
                'entidade_id' => $entityId,
                'dados' => json_encode($data, JSON_UNESCAPED_UNICODE),
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'agente' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
            ]);
        } catch (Throwable $exception) {
            Logger::error('Falha ao registrar auditoria.', ['acao' => $action, 'erro' => $exception->getMessage()]);
        }
    }
}

