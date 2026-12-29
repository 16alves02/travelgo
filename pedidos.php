<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC');
$stmt->execute([(int) $user['id']]);
$orders = $stmt->fetchAll();

$itemStmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');

$pageTitle = 'Pedidos';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Pedidos realizados</h1>

<?php if ($orders === []): ?>
    <div class="empty">
        <p>Ainda não foram feitos pedidos!</p>
        <p><a class="btn btn-primary" href="loja.php">Ver pacotes</a></p>
    </div>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <?php $itemStmt->execute([(int) $order['id']]); $items = $itemStmt->fetchAll(); ?>
        <section class="panel">
            <h2>Pedido #<?= (int) $order['id'] ?> - <?= e(money($order['total'])) ?></h2>
            <p class="form-note"><?= e(order_status_label($order['status'])) ?><?= !empty($order['method']) ? ' | Método: ' . e($order['method']) : '' ?> | Data: <?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></p>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
