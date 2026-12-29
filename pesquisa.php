<?php
$pageTitle = 'Pesquisa';
require_once __DIR__ . '/includes/header.php';

$term = trim((string) ($_GET['q'] ?? ''));
$maxPrice = isset($_GET['preco']) && $_GET['preco'] !== '' ? (float) $_GET['preco'] : null;
$maxDays = isset($_GET['dias']) && $_GET['dias'] !== '' ? (int) $_GET['dias'] : null;
$sort = (string) ($_GET['ordenar'] ?? 'recentes');

$packages = search_packages($term, $maxPrice, $maxDays, $sort);
$favourites = favourite_ids();
?>

<h1 class="page-title">Pesquisar viagens</h1>
<p class="lead">Procura por destino e filtra por preço máximo e duração.</p>

<form method="get" class="panel filters" role="search">
    <div class="field">
        <label for="q">Destino ou palavra-chave</label>
        <input id="q" type="search" name="q" value="<?= e($term) ?>" placeholder="Ex.: Santorini, praia, Japão">
    </div>
    <div class="field">
        <label for="preco">Preço máximo (€)</label>
        <input id="preco" type="number" name="preco" min="0" step="50" value="<?= $maxPrice !== null ? e((string) $maxPrice) : '' ?>">
    </div>
    <div class="field">
        <label for="dias">Duração máxima (dias)</label>
        <input id="dias" type="number" name="dias" min="1" max="30" value="<?= $maxDays !== null ? e((string) $maxDays) : '' ?>">
    </div>
    <div class="field">
        <label for="ordenar">Ordenar por</label>
        <select id="ordenar" name="ordenar">
            <option value="recentes" <?= $sort === 'recentes' ? 'selected' : '' ?>>Mais recentes</option>
            <option value="preco-asc" <?= $sort === 'preco-asc' ? 'selected' : '' ?>>Preço mais baixo</option>
            <option value="preco-desc" <?= $sort === 'preco-desc' ? 'selected' : '' ?>>Preço mais alto</option>
            <option value="duracao" <?= $sort === 'duracao' ? 'selected' : '' ?>>Duração mais curta</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Pesquisar</button>
</form>

<p class="lead"><?= count($packages) ?> pacote(s) encontrado(s).</p>

<?php if ($packages === []): ?>
    <div class="empty">
        <p>Não encontrámos pacotes com esses critérios.</p>
        <p><a href="pesquisa.php">Limpar filtros</a></p>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($packages as $package) {
            package_card($package, $favourites);
        } ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
