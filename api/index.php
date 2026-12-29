<?php
// Front controller para a demo no Vercel (runtime vercel-php).
// Todas as rotas chegam aqui através do vercel.json. Só as páginas reais
// da aplicação e os assets públicos são servidos; o resto dá 404, para
// nunca expor código-fonte (includes/, database/, ficheiros .sql ou .md).
// Localmente, com MySQL ou com o servidor do PHP, este ficheiro não é usado.

declare(strict_types=1);

$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? urldecode($path) : '/';
if ($path === '' || $path === '/') {
    $path = '/index.php';
} elseif ($path === '/admin' || $path === '/admin/') {
    $path = '/admin/index.php';
}

// Assets públicos servidos diretamente, com o tipo de conteúdo certo.
if (preg_match('#^/assets/(css|js|img)/[A-Za-z0-9._-]+$#', $path) === 1) {
    $file = $root . $path;
    $types = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
    ];
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (is_file($file) && isset($types[$extension])) {
        header('Content-Type: ' . $types[$extension]);
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: public, max-age=86400');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            readfile($file);
        }
        return;
    }
}

// Páginas reais da aplicação, com os nomes do projeto original.
$pages = [
    '/index.php', '/loja.php', '/pesquisa.php', '/pacote.php', '/sobre.php',
    '/contacto.php', '/carrinho.php', '/pedidos.php', '/favoritos.php',
    '/login.php', '/registo.php', '/logout.php', '/perfil.php',
    '/admin/index.php', '/admin/pacotes.php', '/admin/pedidos.php',
    '/admin/utilizadores.php', '/admin/mensagens.php',
];

if (in_array($path, $pages, true)) {
    // SCRIPT_NAME com o caminho pedido, para os links relativos e o
    // prefixo das páginas de administração continuarem a funcionar.
    $_SERVER['SCRIPT_NAME'] = $path;
    $_SERVER['PHP_SELF'] = $path;
    chdir($root);
    require $root . $path;
    return;
}

http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');
echo '<!DOCTYPE html><html lang="pt-PT"><head><meta charset="UTF-8">'
    . '<meta name="viewport" content="width=device-width, initial-scale=1">'
    . '<title>Página não encontrada - TravelGo!</title>'
    . '<link rel="icon" type="image/png" href="/assets/img/logo.png">'
    . '<link rel="stylesheet" href="/assets/css/style.css"></head><body>'
    . '<main class="container"><div class="empty not-found">'
    . '<img src="/assets/img/logo.png" alt="Logótipo TravelGo!" width="512" height="896">'
    . '<h1>Página não encontrada</h1>'
    . '<p>Esta página não existe ou já não está disponível.</p>'
    . '<p><a class="btn btn-primary" href="/index.php">Voltar ao início</a> '
    . '<a class="btn btn-ghost" href="/loja.php">Ver pacotes</a></p>'
    . '</div></main></body></html>';
