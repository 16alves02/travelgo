<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');
    $packageId = (int) ($_POST['package_id'] ?? 0);

    if ($action === 'add' && find_package($packageId) !== null) {
        cart_add($packageId, (int) ($_POST['quantity'] ?? 1));
        flash('sucesso', 'Pacote adicionado ao carrinho.');
        redirect('carrinho.php');
    }
    if ($action === 'update') {
        cart_set($packageId, (int) ($_POST['quantity'] ?? 0));
        flash('sucesso', 'Carrinho atualizado.');
        redirect('carrinho.php');
    }
    if ($action === 'remove') {
        cart_set($packageId, 0);
        flash('sucesso', 'Pacote removido do carrinho.');
        redirect('carrinho.php');
    }
    if ($action === 'checkout') {
        $user = require_login();
        $items = cart_items();
        if ($items === []) {
            flash('erro', 'O teu carrinho está vazio.');
            redirect('carrinho.php');
        }
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total, status) VALUES (?, ?, ?)');
            $stmt->execute([(int) $user['id'], cart_total(), 'pendente']);
            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, package_id, title, price, quantity) VALUES (?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $itemStmt->execute([$orderId, (int) $item['id'], $item['title'], $item['price'], (int) $item['quantity']]);
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
        $_SESSION['cart'] = [];
        flash('sucesso', 'Pedido registado. Isto é uma demonstração, não foi feito nenhum pagamento.');
        redirect('pedidos.php');
    }
}

$pageTitle = 'Carrinho';
require_once __DIR__ . '/includes/header.php';
$items = cart_items();
?>

<h1 class="page-title">Carrinho de compras</h1>

<?php if ($items === []): ?>
    <div class="empty">
        <p>O teu carrinho está vazio.</p>
        <p><a class="btn btn-primary" href="loja.php">Ver pacotes</a></p>
    </div>
<?php else: ?>
    <div class="panel">
        <h2>Produtos adicionados</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Pacote</th><th>Preço</th><th>Quantidade</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['title']) ?></td>
                            <td><?= e(money($item['price'])) ?></td>
                            <td>
                                <form method="post" class="qty-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="package_id" value="<?= (int) $item['id'] ?>">
                                    <label class="sr-only" for="qty-<?= (int) $item['id'] ?>">Quantidade de <?= e($item['title']) ?></label>
                                    <input id="qty-<?= (int) $item['id'] ?>" type="number" name="quantity" min="0" max="10" value="<?= (int) $item['quantity'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-small">Atualizar</button>
                                </form>
                            </td>
                            <td><?= e(money($item['subtotal'])) ?></td>
                            <td>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="package_id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Remover</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row"><td colspan="3">Total</td><td><?= e(money(cart_total())) ?></td><td></td></tr>
                </tbody>
            </table>
        </div>

        <?php if (current_user() !== null): ?>
            <form method="post" style="margin-top:1.2rem">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="checkout">
                <button type="submit" class="btn btn-primary">Finalizar pedido (demonstração)</button>
            </form>
        <?php else: ?>
            <p style="margin-top:1.2rem"><a class="btn btn-primary" href="login.php">Inicia sessão para finalizar</a></p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
