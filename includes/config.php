<?php
// Configuração da aplicação TravelGo.
// Os valores podem ser definidos por variáveis de ambiente.
// Por omissão assume um servidor MySQL local, como no XAMPP original.

declare(strict_types=1);

// Lê uma variável de ambiente de forma portátil (local e Vercel).
function env_value(string $name, string $default): string
{
    $value = getenv($name);
    if (is_string($value) && $value !== '') {
        return $value;
    }
    foreach ([$_SERVER[$name] ?? null, $_ENV[$name] ?? null] as $candidate) {
        if (is_string($candidate) && $candidate !== '') {
            return $candidate;
        }
    }
    return $default;
}

define('DB_DRIVER', env_value('DB_DRIVER', 'mysql'));
define('DB_HOST', env_value('DB_HOST', '127.0.0.1'));
define('DB_PORT', env_value('DB_PORT', '3306'));
define('DB_NAME', env_value('DB_NAME', 'travelgo'));
define('DB_USER', env_value('DB_USER', 'travelgo'));
define('DB_PASS', env_value('DB_PASS', 'travelgo'));
define('DB_SQLITE_PATH', env_value('DB_SQLITE_PATH', __DIR__ . '/../database/travelgo.sqlite'));

if (session_status() === PHP_SESSION_NONE) {
    // No Vercel o sistema de ficheiros é só de leitura, exceto /tmp:
    // as sessões da demo vivem aí e reiniciam com a instância.
    if (getenv('VERCEL') !== false || isset($_SERVER['VERCEL'])) {
        session_save_path(sys_get_temp_dir());
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $https,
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
