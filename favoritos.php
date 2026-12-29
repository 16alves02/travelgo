<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $packageId = (int) ($_POST['package_id'] ?? 0);
    if (find_package($packageId) !== null) {
        $stmt = db()->prepare('SELECT 1 FROM favourites WHERE user_id = ? AND package_id = ?');
        $stmt->execute([(int) $user['id'], $packageId]);
        if ($stmt->fetch() !== false) {
            $delete = db()->prepare('DELETE FROM favourites WHERE user_id = ? AND package_id = ?');
            $delete->execute([(int) $user['id'], $packageId]);
            flash('sucesso', 'Removido dos favoritos.');
        } else {
            $insert = db()->prepare('INSERT INTO favourites (user_id, package_id) VALUES (?, ?)');
            $insert->execute([(int) $user['id'], $packageId]);
            flash('sucesso', 'Adicionado aos favoritos.');
        }
    }
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $path = parse_url($referer, PHP_URL_PATH) ?: '';
    redirect(basename($path) === 'favoritos.php' ? 'favoritos.php' : 'loja.php');
}

$stmt = db()->prepare(
    'SELECT p.* FROM packages p INNER JOIN favourites f ON f.package_id = p.id WHERE f.user_id = ? ORDER BY f.created_at DESC'
);
$stmt->execute([(int) $user['id']]);
$packages = $stmt->fetchAll();
$favourites = favourite_ids();

$pageTitle = 'Favoritos';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Os meus favoritos</h1>
<p class="lead">Olá, <?= e($user['name']) ?>. Aqui ficam os destinos que guardaste para mais tarde.</p>

<?php if ($packages === []): ?>
    <div class="empty">
        <p>Ainda não tens favoritos.</p>
        <p><a class="btn btn-primary" href="loja.php">Descobrir pacotes</a></p>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($packages as $package) {
            package_card($package, $favourites);
        } ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
