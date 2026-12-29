<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$orders = db()->query(
    'SELECT o.*, u.name AS user_name, u.email AS user_email
     FROM orders o INNER JOIN users u ON u.id = o.user_id
     ORDER BY o.created_at DESC, o.id DESC'
)->fetchAll();
$itemStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');

$pageTitle = 'Pedidos - Administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Pedidos realizados</h1>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<?php if ($orders === []): ?>
    <div class="empty"><p>Nenhum pedido realizado ainda!</p></div>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <?php $itemStmt->execute([(int) $order['id']]); $items = $itemStmt->fetchAll(); ?>
        <section class="panel">
            <h2>Pedido #<?= (int) $order['id'] ?> - <?= e(money($order['total'])) ?></h2>
            <p class="form-note">
                Cliente: <?= e($order['user_name']) ?> (<?= e($order['user_email']) ?>) |
                Estado: <?= e($order['status']) ?> |
                Data: <?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?>
            </p>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Pacote</th><th>Preço</th><th>Quantidade</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= e($item['title']) ?></td>
                                <td><?= e(money($item['price'])) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td><?= e(money((float) $item['price'] * (int) $item['quantity'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
