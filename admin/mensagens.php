<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $stmt = db()->prepare('DELETE FROM messages WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    flash('sucesso', 'Mensagem excluída.');
    redirect('admin/mensagens.php');
}

$messages = db()->query('SELECT * FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'Mensagens - Administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Mensagens</h1>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<?php if ($messages === []): ?>
    <div class="empty"><p>Ainda não há mensagens.</p></div>
<?php else: ?>
    <?php foreach ($messages as $message): ?>
        <section class="panel">
            <p><strong>ID do utilizador:</strong> <?= $message['user_id'] !== null ? (int) $message['user_id'] : 'visitante' ?></p>
            <p><strong>Nome:</strong> <?= e($message['name']) ?></p>
            <p><strong>Número:</strong> <?= e($message['phone'] ?? '-') ?></p>
            <p><strong>Email:</strong> <?= e($message['email']) ?></p>
            <p><strong>Data:</strong> <?= e(date('d/m/Y H:i', strtotime($message['created_at']))) ?></p>
            <p><strong>Mensagem:</strong> <?= nl2br(e($message['message'])) ?></p>
            <form method="post" data-confirm="Excluir esta mensagem?">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
                <button type="submit" class="btn btn-danger btn-small">Excluir mensagem</button>
            </form>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
