<?php
// Configuração da aplicação TravelGo.
// Os valores podem ser definidos por variáveis de ambiente.
// Por omissão assume um servidor MySQL local, como no XAMPP original.

declare(strict_types=1);

define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql');
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'travelgo');
define('DB_USER', getenv('DB_USER') ?: 'travelgo');
define('DB_PASS', getenv('DB_PASS') ?: 'travelgo');
define('DB_SQLITE_PATH', getenv('DB_SQLITE_PATH') ?: __DIR__ . '/../database/travelgo.sqlite');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

// Prefixo relativo para ligações: as páginas de administração estão numa subpasta.
function base_prefix(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    return str_contains($script, '/admin/') ? '../' : '';
}

function url(string $path): string
{
    return base_prefix() . ltrim($path, '/');
}
