<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$stats = [
    'Receita total' => money(db()->query('SELECT COALESCE(SUM(total), 0) FROM orders')->fetchColumn()),
    'Pedidos' => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'Pacotes' => (int) db()->query('SELECT COUNT(*) FROM packages')->fetchColumn(),
    'Utilizadores' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'Mensagens' => (int) db()->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
    'Favoritos guardados' => (int) db()->query('SELECT COUNT(*) FROM favourites')->fetchColumn(),
];

$pageTitle = 'Painel de administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Painel de administração</h1>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<div class="stats">
    <?php foreach ($stats as $label => $value): ?>
        <div class="stat"><strong><?= e((string) $value) ?></strong><span><?= e($label) ?></span></div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
