<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Core\Database;

if (PHP_SAPI !== 'cli') {
    exit("Este script deve ser executado no terminal.\n");
}

[$script, $nome, $email, $senha] = array_pad($argv, 4, null);
if (!$nome || !$email || !$senha || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
    exit("Uso: php scripts/criar_admin.php \"Nome\" email@dominio senha-com-8-caracteres\n");
}

$sql = 'INSERT INTO usuarios (perfil_id, nome, email, senha)
        SELECT id, :nome, :email, :senha FROM perfis WHERE nome = :perfil';
$statement = Database::connection()->prepare($sql);
$statement->execute([
    'nome' => $nome,
    'email' => mb_strtolower($email),
    'senha' => password_hash($senha, PASSWORD_DEFAULT),
    'perfil' => 'administrador',
]);

echo "Administrador criado com sucesso.\n";

