<?php
require_once __DIR__ . '/includes/functions.php';

$package = find_package((int) ($_GET['id'] ?? 0));
if ($package === null) {
    http_response_code(404);
    $pageTitle = 'Pacote não encontrado';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="empty"><p>Este pacote já não existe.</p><p><a href="loja.php">Ver pacotes disponíveis</a></p></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $package['title'];
$pageDescription = $package['description'];
$relatedStmt = db()->prepare(
    'SELECT * FROM packages WHERE id != ? ORDER BY (country = ?) DESC, created_at DESC, id DESC LIMIT 3'
);
$relatedStmt->execute([(int) $package['id'], $package['country']]);
$related = $relatedStmt->fetchAll();
require_once __DIR__ . '/includes/header.php';
$isFavourite = in_array((int) $package['id'], favourite_ids(), true);
?>

<p class="lead"><a href="index.php">Página Inicial</a> / <a href="loja.php">Pacotes</a> / <?= e($package['title']) ?></p>
<div class="detail">
    <img class="main" src="<?= e(img_url($package['image_url'])) ?>" alt="Fotografia de <?= e($package['destination']) ?>">
    <div>
        <p class="card-place"><?= e($package['destination']) ?>, <?= e($package['country']) ?></p>
        <h1><?= e($package['title']) ?></h1>
        <p class="lead"><?= e($package['description']) ?></p>
        <p><strong>Duração:</strong> <?= (int) $package['duration_days'] ?> dias</p>
        <p class="price"><?= e(money($package['price'])) ?> <span>por pessoa</span></p>
        <div class="card-actions">
            <form method="post" action="carrinho.php" class="add-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                <label class="sr-only" for="qty">Quantidade</label>
                <input id="qty" type="number" name="quantity" value="1" min="1" max="10">
                <button type="submit" class="btn btn-primary">Adicionar ao carrinho</button>
            </form>
            <?php if (current_user() !== null): ?>
                <form method="post" action="favoritos.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                    <button type="submit" class="btn btn-ghost" aria-pressed="<?= $isFavourite ? 'true' : 'false' ?>">
                        <?= $isFavourite ? 'Nos favoritos' : 'Favorito' ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
        <p class="form-note">Reserva de demonstração, sem pagamento real.</p>
    </div>
</div>

<?php if ($related !== []): ?>
    <section class="block">
        <h2>Também podes gostar</h2>
        <div class="grid">
            <?php foreach ($related as $item) {
                package_card($item, favourite_ids());
            } ?>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
