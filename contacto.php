<?php
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$values = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
$user = current_user();
if ($user !== null) {
    $values['name'] = $user['name'];
    $values['email'] = $user['email'];
    $values['phone'] = (string) ($user['phone'] ?? '');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($values as $key => $ignored) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if ($values['name'] === '') {
        $errors[] = 'Indica o teu nome.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Indica um email válido.';
    }
    if (strlen($values['message']) < 5) {
        $errors[] = 'Escreve uma mensagem um pouco mais completa.';
    }

    if ($errors === []) {
        $stmt = db()->prepare('INSERT INTO messages (user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $user !== null ? (int) $user['id'] : null,
            $values['name'],
            $values['email'],
            $values['phone'] !== '' ? $values['phone'] : null,
            $values['message'],
        ]);
        flash('sucesso', 'Mensagem enviada. Obrigado pelo contacto!');
        redirect('contacto.php');
    }
}

$pageTitle = 'Contacto';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Entre em contacto connosco</h1>
<p class="lead">Página Inicial / Contacto</p>
<p class="lead">Preenche os teus dados e a mensagem. A mensagem é enviada para o administrador.</p>

<?php foreach ($errors as $error): ?>
    <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" class="panel narrow">
    <h2>Diga algo!</h2>
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nome</label>
        <input id="name" name="name" required value="<?= e($values['name']) ?>" autocomplete="name" placeholder="Digita o teu nome">
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required value="<?= e($values['email']) ?>" autocomplete="email" placeholder="Digita o teu e-mail">
    </div>
    <div class="field">
        <label for="phone">Telefone (opcional)</label>
        <input id="phone" name="phone" value="<?= e($values['phone']) ?>" autocomplete="tel" placeholder="Digita o teu número">
    </div>
    <div class="field">
        <label for="message">Mensagem</label>
        <textarea id="message" name="message" required placeholder="Digita a tua mensagem"><?= e($values['message']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
