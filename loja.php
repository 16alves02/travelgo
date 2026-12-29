<?php
$pageTitle = 'Pacotes';
require_once __DIR__ . '/includes/header.php';

$packages = search_packages('', null, null, 'recentes');
$favourites = favourite_ids();
?>

<h1 class="page-title">Os nossos pacotes</h1>
<p class="lead">Os últimos pacotes para comprares. Escolhe a quantidade e adiciona ao carrinho.</p>

<?php if ($packages === []): ?>
    <div class="empty"><p>Ainda não foram adicionados pacotes!</p></div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($packages as $package) {
            package_card($package, $favourites);
        } ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
