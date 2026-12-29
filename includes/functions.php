<?php
// Funções partilhadas: segurança, sessão, carrinho e consultas frequentes.

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(float|string $value): string
{
    return number_format((float) $value, 2, ',', '.') . ' €';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(419);
        exit('Sessão expirada. Volta atrás e tenta outra vez.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $stmt = db()->prepare('SELECT id, name, email, phone, role, created_at FROM users WHERE id = ?');
        $stmt->execute([(int) $_SESSION['user_id']]);
        $found = $stmt->fetch();
        $user = $found ?: null;
        if ($user === null) {
            unset($_SESSION['user_id']);
        }
    }
    return $user;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash('erro', 'Inicia sessão para continuar.');
        redirect('login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Acesso reservado ao administrador.');
    }
    return $user;
}

// Carrinho guardado na sessão: [id do pacote => quantidade]
function cart(): array
{
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int
{
    return array_sum(array_map('intval', cart()));
}

function cart_add(int $packageId, int $quantity): void
{
    $quantity = max(1, min(10, $quantity));
    $_SESSION['cart'][$packageId] = min(10, (int) ($_SESSION['cart'][$packageId] ?? 0) + $quantity);
}

function cart_set(int $packageId, int $quantity): void
{
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$packageId]);
    } else {
        $_SESSION['cart'][$packageId] = min(10, $quantity);
    }
}

function cart_items(): array
{
    $items = [];
    foreach (cart() as $packageId => $quantity) {
        $package = find_package((int) $packageId);
        if ($package !== null) {
            $package['quantity'] = (int) $quantity;
            $package['subtotal'] = (float) $package['price'] * (int) $quantity;
            $items[] = $package;
        }
    }
    return $items;
}

function cart_total(): float
{
    return array_sum(array_column(cart_items(), 'subtotal'));
}

function find_package(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM packages WHERE id = ?');
    $stmt->execute([$id]);
    $package = $stmt->fetch();
    return $package ?: null;
}

function latest_packages(int $limit = 6): array
{
    $stmt = db()->prepare('SELECT * FROM packages ORDER BY created_at DESC, id DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function order_status_label(string $status): string
{
    return $status === 'concluido' ? 'Pagamento concluído' : 'Pagamento pendente';
}

function search_packages(string $term, ?float $maxPrice, ?int $maxDays, string $sort, string $country = '', ?float $minPrice = null): array
{
    $sql = 'SELECT * FROM packages WHERE 1 = 1';
    $params = [];

    if ($term !== '') {
        $sql .= ' AND (title LIKE ? OR destination LIKE ? OR country LIKE ? OR description LIKE ?)';
        $like = '%' . $term . '%';
        array_push($params, $like, $like, $like, $like);
    }
    if ($country !== '') {
        $sql .= ' AND country = ?';
        $params[] = $country;
    }
    if ($minPrice !== null) {
        $sql .= ' AND price >= ?';
        $params[] = $minPrice;
    }
    if ($maxPrice !== null) {
        $sql .= ' AND price <= ?';
        $params[] = $maxPrice;
    }
    if ($maxDays !== null) {
        $sql .= ' AND duration_days <= ?';
        $params[] = $maxDays;
    }

    $sql .= match ($sort) {
        'preco-asc' => ' ORDER BY price ASC',
        'preco-desc' => ' ORDER BY price DESC',
        'duracao' => ' ORDER BY duration_days ASC',
        default => ' ORDER BY created_at DESC, id DESC',
    };

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function favourite_ids(): array
{
    $user = current_user();
    if ($user === null) {
        return [];
    }
    $stmt = db()->prepare('SELECT package_id FROM favourites WHERE user_id = ?');
    $stmt->execute([(int) $user['id']]);
    return array_map('intval', array_column($stmt->fetchAll(), 'package_id'));
}

// Imagens locais (assets/img/...) precisam do prefixo certo nas páginas de administração.
function img_url(string $path): string
{
    return str_starts_with($path, 'http://') || str_starts_with($path, 'https://') ? $path : url($path);
}

// Cartão de pacote usado na página inicial, loja, pesquisa e favoritos.
function package_card(array $package, array $favouriteIds = []): void
{
    $isFavourite = in_array((int) $package['id'], $favouriteIds, true);
    ?>
    <article class="card">
        <a class="card-media" href="<?= e(url('pacote.php?id=' . (int) $package['id'])) ?>">
            <img src="<?= e(img_url($package['image_url'])) ?>" alt="Fotografia de <?= e($package['destination']) ?>" loading="lazy">
            <span class="badge"><?= (int) $package['duration_days'] ?> dias</span>
        </a>
        <div class="card-body">
            <p class="card-place"><?= e($package['destination']) ?>, <?= e($package['country']) ?></p>
            <h3><a href="<?= e(url('pacote.php?id=' . (int) $package['id'])) ?>"><?= e($package['title']) ?></a></h3>
            <p class="card-text"><?= e($package['description']) ?></p>
            <p class="price"><?= e(money($package['price'])) ?> <span>por pessoa</span></p>
            <div class="card-actions">
                <form method="post" action="<?= e(url('carrinho.php')) ?>" class="add-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                    <label class="sr-only" for="qty-<?= (int) $package['id'] ?>">Quantidade</label>
                    <input id="qty-<?= (int) $package['id'] ?>" type="number" name="quantity" value="1" min="1" max="10">
                    <button type="submit" class="btn btn-primary">Adicionar ao carrinho</button>
                </form>
                <?php if (current_user() !== null): ?>
                    <form method="post" action="<?= e(url('favoritos.php')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                        <button type="submit" class="btn btn-ghost" aria-pressed="<?= $isFavourite ? 'true' : 'false' ?>">
                            <?= $isFavourite ? 'Nos favoritos' : 'Favorito' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php
}
