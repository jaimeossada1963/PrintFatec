<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Gravador simples de logs estruturados em JSON por linha.
 */
final class Logger
{
    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        $record = json_encode([
            'data' => date(DATE_ATOM),
            'nivel' => $level,
            'mensagem' => $message,
            'contexto' => $context,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        error_log($record . PHP_EOL, 3, BASE_PATH . '/storage/logs/app-' . date('Y-m-d') . '.log');
    }
}

