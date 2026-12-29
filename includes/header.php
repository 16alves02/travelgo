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
    <meta name="description" content="<?= e($pageDescription ?? 'TravelGo! - As melhores viagens estão aqui! Pacotes de viagem para descobrir o mundo ao melhor preço.') ?>">
    <meta name="theme-color" content="#0e3a45">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TravelGo!">
    <meta property="og:title" content="<?= e($pageTitle) ?> - TravelGo!">
    <meta property="og:description" content="<?= e($pageDescription ?? 'As melhores viagens estão aqui! Crie memórias inesquecíveis e descubra destinos incríveis.') ?>">
    <meta property="og:image" content="<?= e(url('assets/img/logo.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css?v=20261229b')) ?>">
    <link rel="icon" type="image/png" href="<?= e(url('assets/img/logo.png')) ?>">
</head>
<body>
<a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>
<div class="topbar">
    <div class="container topbar-inner">
        <?php if ($user !== null): ?>
            <span>Novo <a href="<?= e(url('login.php')) ?>">Login</a> | <a href="<?= e(url('registo.php')) ?>">Registo</a></span>
            <span>Olá, <?= e(explode(' ', $user['name'])[0]) ?></span>
        <?php else: ?>
            <span><a href="<?= e(url('login.php')) ?>">Login</a> | <a href="<?= e(url('registo.php')) ?>">Registo</a></span>
        <?php endif; ?>
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= e(url('index.php')) ?>" aria-label="TravelGo! - página inicial">
            <img class="logo-img" style="height:46px;width:auto" src="<?= e(url('assets/img/logo.png')) ?>" alt="" width="512" height="896"><span><span class="logo-travel">Travel</span><span class="logo-go">Go!</span></span>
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
                <a href="<?= e(url('perfil.php')) ?>">Perfil</a>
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
            <span class="header-icons">
                <a href="<?= e(url('pesquisa.php')) ?>" aria-label="Pesquisar pacotes" title="Pesquisa"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg></a>
                <a href="<?= e(url($user !== null ? 'perfil.php' : 'login.php')) ?>" aria-label="<?= $user !== null ? 'O meu perfil' : 'Login' ?>" title="<?= $user !== null ? 'Perfil' : 'Login' ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5z"/></svg></a>
                <a href="<?= e(url('carrinho.php')) ?>" aria-label="Carrinho de compras, <?= cart_count() ?> itens" title="Carrinho"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM3 2h3l2.6 12.5a2 2 0 0 0 2 1.5h8.9a2 2 0 0 0 2-1.6L23 6H6"/></svg> (<?= cart_count() ?>)</a>
            </span>
        </nav>
    </div>
</header>
<main id="conteudo" class="container">
    <?php foreach (take_flashes() as $flash): ?>
        <p class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>
