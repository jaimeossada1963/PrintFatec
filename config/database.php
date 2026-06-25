<?php

declare(strict_types=1);

use App\Core\Env;

return [
    'driver' => 'pgsql',
    'host' => Env::get('DB_HOST', '127.0.0.1'),
    'port' => Env::get('DB_PORT', '5432'),
    'database' => Env::get('DB_NAME', 'printfatec'),
    'username' => Env::get('DB_USER', 'printfatec'),
    'password' => Env::get('DB_PASSWORD', ''),
];

