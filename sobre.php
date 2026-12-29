<?php
require_once __DIR__ . '/includes/functions.php';

$errors = [];
$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($user === null) {
        flash('erro', 'Inicia sessão para deixares uma avaliação.');
        redirect('login.php');
    }
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim((string) ($_POST['comment'] ?? ''));
    if ($rating < 1 || $rating > 5) {
        $errors[] = 'Escolhe uma classificação de 1 a 5.';
    }
    if (strlen($comment) < 5) {
        $errors[] = 'Escreve um comentário um pouco mais completo.';
    }
    if ($errors === []) {
        $stmt = db()->prepare('INSERT INTO reviews (user_id, name, rating, comment) VALUES (?, ?, ?, ?)');
        $stmt->execute([(int) $user['id'], $user['name'], $rating, $comment]);
        flash('sucesso', 'Avaliação publicada. Obrigado!');
        redirect('sobre.php');
    }
}

$pageTitle = 'Sobre';
require_once __DIR__ . '/includes/header.php';

$reviews = db()->query('SELECT * FROM reviews ORDER BY created_at DESC, id DESC')->fetchAll();
?>

<h1 class="page-title">Sobre nós</h1>

<section class="panel about-panel">
    <img src="assets/img/paris.jpg" alt="Fotografia de Paris ao entardecer">
    <div>
    <h2>Porque escolher-nos?</h2>
    <p>A TravelGo! nasceu como projeto de aptidão profissional e cresceu com uma ideia simples: ajudar as pessoas a escolher a melhor opção de preço e qualidade numa viagem.</p>
    <p>Reunimos pacotes para destinos em Portugal e no resto do mundo, com informação clara sobre preço, duração e o que está incluído, para planeares a tua próxima aventura sem complicações.</p>
    <a class="btn btn-primary" href="contacto.php">Contacte-Nos</a>
    </div>
</section>

<section class="block">
    <h2>Avaliação dos nossos clientes</h2>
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

<section class="block">
    <h2>Deixa a tua avaliação</h2>
    <?php foreach ($errors as $error): ?>
        <p class="alert alert-erro" role="alert"><?= e($error) ?></p>
    <?php endforeach; ?>
    <?php if ($user !== null): ?>
        <form method="post" class="panel narrow">
            <?= csrf_field() ?>
            <div class="field">
                <label for="rating">Classificação</label>
                <select id="rating" name="rating" required>
                    <option value="5">5 - Excelente</option>
                    <option value="4">4 - Muito bom</option>
                    <option value="3">3 - Bom</option>
                    <option value="2">2 - Fraco</option>
                    <option value="1">1 - Mau</option>
                </select>
            </div>
            <div class="field">
                <label for="comment">Comentário</label>
                <textarea id="comment" name="comment" required placeholder="Conta como foi a tua viagem"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publicar avaliação</button>
        </form>
    <?php else: ?>
        <p class="lead"><a href="login.php">Inicia sessão</a> para deixares a tua avaliação.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
