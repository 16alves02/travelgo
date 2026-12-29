<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$errors = [];
$editing = null;
$values = ['title' => '', 'destination' => '', 'country' => '', 'price' => '', 'duration_days' => '', 'description' => '', 'image_url' => ''];

if (isset($_GET['editar'])) {
    $editing = find_package((int) $_GET['editar']);
    if ($editing !== null) {
        foreach ($values as $key => $ignored) {
            $values[$key] = (string) $editing[$key];
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $stmt = db()->prepare('DELETE FROM packages WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        flash('sucesso', 'Pacote excluído.');
        redirect('admin/pacotes.php');
    }

    foreach ($values as $key => $ignored) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $id = (int) ($_POST['id'] ?? 0);

    if ($values['title'] === '' || $values['destination'] === '' || $values['country'] === '') {
        $errors[] = 'Preenche título, destino e país.';
    }
    if (!is_numeric($values['price']) || (float) $values['price'] <= 0) {
        $errors[] = 'Indica um preço válido maior que zero.';
    }
    if (!ctype_digit($values['duration_days']) || (int) $values['duration_days'] < 1) {
        $errors[] = 'Indica uma duração válida em dias.';
    }
    if ($values['description'] === '') {
        $errors[] = 'Escreve uma descrição.';
    }
    // A imagem é um URL https ou um caminho local em assets/img/, em vez de
    // upload de ficheiro, por ser mais simples e seguro.
    $isHttpsUrl = filter_var($values['image_url'], FILTER_VALIDATE_URL) && str_starts_with($values['image_url'], 'https://');
    $isLocalImage = (bool) preg_match('#^assets/img/[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$#', $values['image_url']);
    if (!$isHttpsUrl && !$isLocalImage) {
        $errors[] = 'Indica um URL https de imagem ou um caminho local como assets/img/porto.jpg.';
    }

    if ($errors === []) {
        if ($id > 0) {
            $stmt = db()->prepare('UPDATE packages SET title = ?, destination = ?, country = ?, price = ?, duration_days = ?, description = ?, image_url = ? WHERE id = ?');
            $stmt->execute([$values['title'], $values['destination'], $values['country'], $values['price'], $values['duration_days'], $values['description'], $values['image_url'], $id]);
            flash('sucesso', 'Pacote atualizado.');
        } else {
            $stmt = db()->prepare('INSERT INTO packages (title, destination, country, price, duration_days, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$values['title'], $values['destination'], $values['country'], $values['price'], $values['duration_days'], $values['description'], $values['image_url']]);
            flash('sucesso', 'Pacote adicionado.');
        }
        redirect('admin/pacotes.php');
    }
    $editing = $id > 0 ? ['id' => $id] : null;
}

$packages = search_packages('', null, null, 'recentes');

$pageTitle = 'Pacotes - Administração';
require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Pacotes</h1>
<?php require_once __DIR__ . '/../includes/admin-nav.php'; ?>

<?php foreach ($errors as $error): ?>
    <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" class="panel">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $editing !== null ? (int) $editing['id'] : 0 ?>">
    <h2><?= $editing !== null ? 'Atualizar pacote' : 'Adicionar pacote/viagem' ?></h2>
    <div class="form-grid">
        <div class="field">
            <label for="title">Título</label>
            <input id="title" name="title" required value="<?= e($values['title']) ?>" placeholder="Digita o nome do produto">
        </div>
        <div class="field">
            <label for="destination">Destino</label>
            <input id="destination" name="destination" required value="<?= e($values['destination']) ?>">
        </div>
        <div class="field">
            <label for="country">País</label>
            <input id="country" name="country" required value="<?= e($values['country']) ?>">
        </div>
        <div class="field">
            <label for="price">Preço (€)</label>
            <input id="price" type="number" name="price" min="1" step="0.01" required value="<?= e($values['price']) ?>" placeholder="Digita o preço do produto">
        </div>
        <div class="field">
            <label for="duration_days">Duração (dias)</label>
            <input id="duration_days" type="number" name="duration_days" min="1" max="60" required value="<?= e($values['duration_days']) ?>">
        </div>
        <div class="field">
            <label for="image_url">Imagem (URL https ou assets/img/...)</label>
            <input id="image_url" name="image_url" required value="<?= e($values['image_url']) ?>" placeholder="assets/img/porto.jpg">
        </div>
        <div class="field full">
            <label for="description">Descrição</label>
            <textarea id="description" name="description" required placeholder="Digita a descrição do produto"><?= e($values['description']) ?></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><?= $editing !== null ? 'Atualizar' : 'Adicionar produto' ?></button>
    <?php if ($editing !== null): ?>
        <a class="btn btn-ghost" href="pacotes.php">Cancelar</a>
    <?php endif; ?>
</form>

<section class="panel">
    <h2>Pacotes existentes</h2>
    <?php if ($packages === []): ?>
        <p>Ainda não foram adicionados produtos!</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Imagem</th><th>Título</th><th>Destino</th><th>Preço</th><th>Dias</th><th>Ações</th></tr></thead>
                <tbody>
                    <?php foreach ($packages as $package): ?>
                        <tr>
                            <td><img class="thumb" src="<?= e(img_url($package['image_url'])) ?>" alt=""></td>
                            <td><?= e($package['title']) ?></td>
                            <td><?= e($package['destination']) ?>, <?= e($package['country']) ?></td>
                            <td><?= e(money($package['price'])) ?></td>
                            <td><?= (int) $package['duration_days'] ?></td>
                            <td>
                                <a class="btn btn-ghost btn-small" href="pacotes.php?editar=<?= (int) $package['id'] ?>">Atualizar</a>
                                <form method="post" class="inline-form" data-confirm="Excluir este pacote?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $package['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
