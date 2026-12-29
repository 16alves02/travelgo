<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user() !== null) {
    redirect('index.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user !== false && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        flash('sucesso', 'Bem-vindo de volta, ' . explode(' ', $user['name'])[0] . '!');
        redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    $errors[] = 'Email ou palavra-passe incorretos.';
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Faça login agora</h1>

<?php foreach ($errors as $error): ?>
    <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" class="panel narrow">
    <?= csrf_field() ?>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required value="<?= e($email) ?>" autocomplete="email" placeholder="Digita o teu email">
    </div>
    <div class="field">
        <label for="password">Palavra-passe</label>
        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Digita a tua palavra-passe">
    </div>
    <button type="submit" class="btn btn-primary">Fazer login agora</button>
    <p class="form-note">Não tens uma conta? <a href="registo.php">Regista-te agora</a></p>

    <div class="demo-box">
        <h2>Acesso de demonstração</h2>
        <p>Administrador: <strong>admin@travelgo.pt</strong> / <strong>admin123</strong></p>
        <p>Cliente: <strong>cliente@travelgo.pt</strong> / <strong>cliente123</strong></p>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
