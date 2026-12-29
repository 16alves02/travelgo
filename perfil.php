<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$errors = [];
$values = ['name' => $user['name'], 'phone' => (string) ($user['phone'] ?? '')];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'dados') {
        $values['name'] = trim((string) ($_POST['name'] ?? ''));
        $values['phone'] = trim((string) ($_POST['phone'] ?? ''));
        if ($values['name'] === '') {
            $errors[] = 'Indica o teu nome.';
        }
        if ($errors === []) {
            $stmt = db()->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
            $stmt->execute([$values['name'], $values['phone'] !== '' ? $values['phone'] : null, (int) $user['id']]);
            flash('sucesso', 'Perfil atualizado.');
            redirect('perfil.php');
        }
    }

    if ($action === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');
        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([(int) $user['id']]);
        $hash = (string) $stmt->fetchColumn();
        if (!password_verify($current, $hash)) {
            $errors[] = 'A palavra-passe atual está incorreta.';
        } elseif (strlen($new) < 8) {
            $errors[] = 'A nova palavra-passe tem de ter pelo menos 8 caracteres.';
        } elseif ($new !== $confirm) {
            $errors[] = 'As palavras-passe não coincidem.';
        } else {
            $update = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($new, PASSWORD_DEFAULT), (int) $user['id']]);
            session_regenerate_id(true);
            flash('sucesso', 'Palavra-passe alterada.');
            redirect('perfil.php');
        }
    }
}

$counts = [
    'Pedidos' => (int) db()->query('SELECT COUNT(*) FROM orders WHERE user_id = ' . (int) $user['id'])->fetchColumn(),
    'Favoritos' => (int) db()->query('SELECT COUNT(*) FROM favourites WHERE user_id = ' . (int) $user['id'])->fetchColumn(),
    'Avaliações' => (int) db()->query('SELECT COUNT(*) FROM reviews WHERE user_id = ' . (int) $user['id'])->fetchColumn(),
];

$pageTitle = 'Perfil';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">O meu perfil</h1>
<p class="lead">Olá, <?= e($user['name']) ?>. Conta criada em <?= e(date('d/m/Y', strtotime($user['created_at']))) ?>, email <?= e($user['email']) ?>.</p>

<div class="stats">
    <?php foreach ($counts as $label => $value): ?>
        <div class="stat"><strong><?= $value ?></strong><span><?= e($label) ?></span></div>
    <?php endforeach; ?>
</div>

<?php foreach ($errors as $error): ?>
    <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" class="panel narrow">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="dados">
    <h2>Dados pessoais</h2>
    <div class="field">
        <label for="name">Nome</label>
        <input id="name" name="name" required value="<?= e($values['name']) ?>" autocomplete="name">
    </div>
    <div class="field">
        <label for="phone">Telefone (opcional)</label>
        <input id="phone" name="phone" value="<?= e($values['phone']) ?>" autocomplete="tel">
    </div>
    <button type="submit" class="btn btn-primary">Guardar dados</button>
</form>

<form method="post" class="panel narrow">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password">
    <h2>Alterar palavra-passe</h2>
    <div class="field">
        <label for="current_password">Palavra-passe atual</label>
        <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
    </div>
    <div class="field">
        <label for="new_password">Nova palavra-passe</label>
        <input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password">
    </div>
    <div class="field">
        <label for="new_password_confirm">Confirma a nova palavra-passe</label>
        <input id="new_password_confirm" type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password">
    </div>
    <button type="submit" class="btn btn-primary">Alterar palavra-passe</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
