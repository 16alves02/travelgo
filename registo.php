<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user() !== null) {
    redirect('index.php');
}

$errors = [];
$values = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($values as $key => $ignored) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($values['name'] === '') {
        $errors[] = 'Indica o teu nome.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Indica um email válido.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    }
    if ($password !== $confirm) {
        $errors[] = 'As palavras-passe não coincidem.';
    }

    if ($errors === []) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$values['email']]);
        if ($stmt->fetch() !== false) {
            $errors[] = 'Já existe uma conta com esse email.';
        }
    }

    if ($errors === []) {
        $stmt = db()->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $values['name'],
            $values['email'],
            $values['phone'] !== '' ? $values['phone'] : null,
            password_hash($password, PASSWORD_DEFAULT),
            'utilizador',
        ]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) db()->lastInsertId();
        flash('sucesso', 'Conta criada. Boas viagens!');
        redirect('index.php');
    }
}

$pageTitle = 'Registo';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Registe-se agora</h1>

<?php foreach ($errors as $error): ?>
    <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" class="panel narrow">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nome</label>
        <input id="name" name="name" required value="<?= e($values['name']) ?>" autocomplete="name" placeholder="Digita o teu nome">
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required value="<?= e($values['email']) ?>" autocomplete="email" placeholder="Digita o teu email">
    </div>
    <div class="field">
        <label for="phone">Telefone (opcional)</label>
        <input id="phone" name="phone" value="<?= e($values['phone']) ?>" autocomplete="tel" placeholder="Digita o teu número">
    </div>
    <div class="field">
        <label for="password">Palavra-passe</label>
        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Digita a tua palavra-passe">
    </div>
    <div class="field">
        <label for="password_confirm">Confirma a palavra-passe</label>
        <input id="password_confirm" type="password" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="Confirma a tua palavra-passe">
    </div>
    <button type="submit" class="btn btn-primary">Registar agora</button>
    <p class="form-note">Já tens uma conta? <a href="login.php">Faz login agora</a></p>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
