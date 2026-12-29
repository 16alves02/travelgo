<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'TravelGo!';
$user = current_user();
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - TravelGo!</title>
    <meta name="description" content="TravelGo! - pacotes de viagem para descobrir o mundo ao melhor preço.">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='46' fill='%230e3a45'/%3E%3Ctext x='50' y='66' font-size='52' text-anchor='middle' fill='%23f97316' font-family='Arial' font-weight='bold'%3ET%3C/text%3E%3C/svg%3E">
</head>
<body>
<a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= e(url('index.php')) ?>" aria-label="TravelGo! - página inicial">
            <span class="logo-travel">Travel</span><span class="logo-go">Go!</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" data-nav-toggle>Menu</button>
        <nav id="menu" class="main-nav" aria-label="Navegação principal">
            <a href="<?= e(url('index.php')) ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Início</a>
            <a href="<?= e(url('loja.php')) ?>" <?= $currentPage === 'loja.php' ? 'aria-current="page"' : '' ?>>Pacotes</a>
            <a href="<?= e(url('pesquisa.php')) ?>" <?= $currentPage === 'pesquisa.php' ? 'aria-current="page"' : '' ?>>Pesquisa</a>
            <a href="<?= e(url('sobre.php')) ?>" <?= $currentPage === 'sobre.php' ? 'aria-current="page"' : '' ?>>Sobre</a>
            <a href="<?= e(url('contacto.php')) ?>" <?= $currentPage === 'contacto.php' ? 'aria-current="page"' : '' ?>>Contacto</a>
            <a href="<?= e(url('carrinho.php')) ?>" <?= $currentPage === 'carrinho.php' ? 'aria-current="page"' : '' ?>>Carrinho (<?= cart_count() ?>)</a>
            <?php if ($user !== null): ?>
                <a href="<?= e(url('pedidos.php')) ?>">Pedidos</a>
                <a href="<?= e(url('favoritos.php')) ?>">Favoritos</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= e(url('admin/index.php')) ?>">Administração</a>
                <?php endif; ?>
                <span class="nav-user">Olá, <?= e(explode(' ', $user['name'])[0]) ?></span>
                <form method="post" action="<?= e(url('logout.php')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="nav-button">Sair</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Login</a>
                <a class="btn btn-primary btn-small" href="<?= e(url('registo.php')) ?>">Registo</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="conteudo" class="container">
    <?php foreach (take_flashes() as $flash): ?>
        <p class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>
