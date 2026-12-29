</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <section>
            <h2>Links rápidos</h2>
            <ul>
                <li><a href="<?= e(url('index.php')) ?>">Início</a></li>
                <li><a href="<?= e(url('sobre.php')) ?>">Sobre</a></li>
                <li><a href="<?= e(url('loja.php')) ?>">Pacotes</a></li>
                <li><a href="<?= e(url('contacto.php')) ?>">Contacto</a></li>
            </ul>
        </section>
        <section>
            <h2>Links extras</h2>
            <ul>
                <li><a href="<?= e(url('login.php')) ?>">Login</a></li>
                <li><a href="<?= e(url('registo.php')) ?>">Registo</a></li>
                <li><a href="<?= e(url('carrinho.php')) ?>">Carrinho</a></li>
                <li><a href="<?= e(url('pedidos.php')) ?>">Pedidos</a></li>
                <li><a href="<?= e(url('favoritos.php')) ?>">Favoritos</a></li>
                <li><a href="<?= e(url('perfil.php')) ?>">Perfil</a></li>
                <li><a href="<?= e(url('pesquisa.php')) ?>">Pesquisa</a></li>
            </ul>
        </section>
        <section>
            <h2>Informações de contacto</h2>
            <ul>
                <li><a href="mailto:travelgo@info.pt">travelgo@info.pt</a></li>
                <li>Aveiro, Portugal - 3700-123</li>
            </ul>
            <p class="footer-note">Projeto de demonstração. As reservas não envolvem pagamentos reais.</p>
        </section>
    </div>
    <p class="container footer-base"><img class="footer-logo" style="height:52px;width:auto;vertical-align:middle" src="<?= e(url('assets/img/logo.png')) ?>" alt="Logótipo TravelGo!" width="512" height="896"> TravelGo! - As melhores viagens estão aqui.</p>
</footer>
<script src="<?= e(url('assets/js/main.js')) ?>" defer></script>
</body>
</html>
