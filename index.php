<?php
$pageTitle = 'Início';
require_once __DIR__ . '/includes/header.php';

$packages = latest_packages(6);
$favourites = favourite_ids();
?>

<section class="hero">
    <h1>As melhores viagens estão aqui!</h1>
    <p>Descobre pacotes de viagem escolhidos a dedo, compara preços e durações e reserva em poucos minutos.</p>
    <a class="btn btn-primary" href="loja.php">Saiba mais</a>
    <a class="btn btn-light" href="pesquisa.php">Pesquisar destinos</a>
</section>

<section class="block">
    <div class="section-head">
        <div>
            <h2>Últimos pacotes</h2>
            <p class="lead">Os pacotes mais recentes adicionados pela nossa equipa.</p>
        </div>
        <a href="loja.php">Ver todos os pacotes</a>
    </div>

    <?php if ($packages === []): ?>
        <div class="empty">
            <p>Ainda não foram adicionados pacotes!</p>
            <p>Volta em breve, estamos a preparar novas viagens.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($packages as $package) {
                package_card($package, $favourites);
            } ?>
        </div>
    <?php endif; ?>
</section>

<section class="block two-col">
    <div class="panel">
        <h2>Sobre nós</h2>
        <p>Somos uma equipa apaixonada por viagens, criada para ajudar cada pessoa a encontrar a melhor opção de preço e qualidade para a sua próxima aventura.</p>
        <a class="btn btn-ghost" href="sobre.php">Ler mais</a>
    </div>
    <div class="panel">
        <h2>Alguma pergunta?</h2>
        <p>Estamos aqui para ajudar. Fala connosco para saber mais informações ou esclarecer qualquer dúvida sobre os pacotes.</p>
        <a class="btn btn-primary" href="contacto.php">Contacte-nos</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
