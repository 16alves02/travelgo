<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$stats = [
    'Total pendentes' => money(db()->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'pendente'")->fetchColumn()),
    'Pagamentos concluídos' => money(db()->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'concluido'")->fetchColumn()),
    'Pedidos realizados' => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'Produtos adicionados' => (int) db()->query('SELECT COUNT(*) FROM packages')->fetchColumn(),
    'Utilizadores normais' => (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'utilizador'")->fetchColumn(),
    'Utilizadores administradores' => (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
    'Total de contas' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'Novas mensagens' => (int) db()->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
];

$pageTitle = 'Painel de administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Painel de administração</h1>
<p class="lead">Painel de administrativo, como no projeto original: pendentes, pagamentos concluídos, pedidos, produtos, contas e mensagens.</p>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<div class="stats">
    <?php foreach ($stats as $label => $value): ?>
        <div class="stat"><strong><?= e((string) $value) ?></strong><span><?= e($label) ?></span></div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
