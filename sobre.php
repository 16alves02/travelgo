<?php
$pageTitle = 'Sobre';
require_once __DIR__ . '/includes/header.php';

$reviews = db()->query('SELECT * FROM reviews ORDER BY created_at DESC, id DESC')->fetchAll();
?>

<h1 class="page-title">Sobre nós</h1>

<section class="panel">
    <p>A TravelGo! nasceu como projeto de aptidão profissional e cresceu com uma ideia simples: ajudar as pessoas a escolher a melhor opção de preço e qualidade numa viagem.</p>
    <p>Reunimos pacotes para destinos em Portugal e no resto do mundo, com informação clara sobre preço, duração e o que está incluído, para planeares a tua próxima aventura sem complicações.</p>
    <a class="btn btn-primary" href="contacto.php">Contacte-nos</a>
</section>

<section class="block">
    <h2>Avaliações dos clientes</h2>
    <?php if ($reviews === []): ?>
        <div class="empty"><p>Ainda não há avaliações.</p></div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($reviews as $review): ?>
                <article class="review">
                    <p class="stars" aria-label="Avaliação de <?= (int) $review['rating'] ?> em 5">
                        <?= str_repeat('★', (int) $review['rating']) . str_repeat('☆', 5 - (int) $review['rating']) ?>
                    </p>
                    <p><?= e($review['comment']) ?></p>
                    <footer><?= e($review['name']) ?></footer>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
