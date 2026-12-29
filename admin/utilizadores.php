<?php
require_once __DIR__ . '/../includes/functions.php';
$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id === (int) $admin['id']) {
        flash('erro', 'Não podes excluir a tua própria conta de administrador.');
    } else {
        $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        flash('sucesso', 'Utilizador eliminado com sucesso!');
    }
    redirect('admin/utilizadores.php');
}

$users = db()->query('SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC, id DESC')->fetchAll();

$pageTitle = 'Utilizadores - Administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Contas de utilizadores</h1>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Papel</th><th>Registo</th><th>Ações</th></tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= (int) $user['id'] ?></td>
                        <td><?= e($user['name']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= e($user['phone'] ?? '-') ?></td>
                        <td><?= $user['role'] === 'admin' ? 'Administrador' : 'Utilizador' ?></td>
                        <td><?= e(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                        <td>
                            <?php if ((int) $user['id'] !== (int) $admin['id']): ?>
                                <form method="post" data-confirm="Excluir este utilizador?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Excluir utilizador</button>
                                </form>
                            <?php else: ?>
                                <span class="form-note">És tu</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
