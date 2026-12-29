<?php
// Esquema e dados iniciais em SQLite, partilhados entre o setup local
// (database/setup-sqlite.php) e a demo no Vercel, onde a base é criada
// automaticamente na primeira utilização de cada instância.
// O MySQL continua a ser o motor principal, fiel ao projeto original.

declare(strict_types=1);

function travelgo_sqlite_schema(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilizador',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS packages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    destination TEXT NOT NULL,
    country TEXT NOT NULL,
    price REAL NOT NULL,
    duration_days INTEGER NOT NULL,
    description TEXT NOT NULL,
    image_url TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    customer_name TEXT,
    phone TEXT,
    email TEXT,
    method TEXT,
    address TEXT,
    total REAL NOT NULL,
    status TEXT NOT NULL DEFAULT 'pendente',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    package_id INTEGER REFERENCES packages(id) ON DELETE SET NULL,
    title TEXT NOT NULL,
    price REAL NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS favourites (
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    package_id INTEGER NOT NULL REFERENCES packages(id) ON DELETE CASCADE,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, package_id)
);
CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    name TEXT NOT NULL,
    rating INTEGER NOT NULL,
    comment TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
SQL);
}

function travelgo_sqlite_seed_data(PDO $pdo): void
{
    // Utilizadores de demonstração, com hashes gerados na hora.
    $userStmt = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
    $userStmt->execute(['Administrador TravelGo', 'admin@travelgo.pt', '910000000', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
    $userStmt->execute(['Cliente Demonstração', 'cliente@travelgo.pt', '920000000', password_hash('cliente123', PASSWORD_DEFAULT), 'utilizador']);

    // Os mesmos pacotes do database/seed.sql.
    $packages = [
        ['Porto e Douro sem pressas', 'Porto', 'Portugal', 349.00, 4,
         'Quatro dias entre a Ribeira do Porto, as caves de Vila Nova de Gaia e um cruzeiro no Douro, com alojamento central e pequeno-almoço incluído.',
         'assets/img/porto.jpg'],
        ['Santorini ao pôr do sol', 'Santorini', 'Grécia', 899.00, 5,
         'Casas brancas, cúpulas azuis e o pôr do sol de Oia. Inclui voo, hotel com vista para a caldeira e passeio de barco às ilhas vulcânicas.',
         'assets/img/santorini.jpg'],
        ['Paris clássico', 'Paris', 'França', 649.00, 4,
         'Torre Eiffel, Montmartre e um cruzeiro no Sena ao fim do dia. Hotel junto ao metro e entradas prioritárias nos museus principais.',
         'assets/img/paris.jpg'],
        ['Bali entre templos e arrozais', 'Ubud', 'Indonésia', 1299.00, 9,
         'Nove dias entre templos, arrozais em socalcos e praias de areia clara, com guia local e tempo livre para descansar.',
         'assets/img/bali.jpg'],
        ['Quioto e os templos antigos', 'Quioto', 'Japão', 1499.00, 8,
         'Bambuzais de Arashiyama, o pavilhão dourado e as ruas de Gion ao entardecer, com passe de comboio incluído.',
         'assets/img/quioto.jpg'],
        ['Islândia, terra de fogo e gelo', 'Reiquiavique', 'Islândia', 1199.00, 6,
         'Cascatas, praias de areia negra e a lagoa glaciar de Jökulsárlón, com caça às auroras boreais nas noites limpas.',
         'assets/img/islandia.jpg'],
        ['Maldivas em modo descanso', 'Atol de Malé', 'Maldivas', 1899.00, 7,
         'Uma semana numa ilha de águas turquesa, com snorkeling nos recifes e jantar na praia incluídos.',
         'assets/img/maldivas.jpg'],
        ['Costa Amalfitana de carro', 'Positano', 'Itália', 999.00, 6,
         'Positano, Amalfi e Ravello pela estrada mais bonita de Itália, com paragens para limoncello e banhos de mar.',
         'assets/img/amalfi.jpg'],
        ['Pacote de férias em Cancún', 'Cancún', 'México', 1355.00, 7,
         'Sete dias de praia e mar turquesa em Cancún, com hotel junto à zona hoteleira e passeio às ruínas maias incluído.',
         'assets/img/amalfi.jpg'],
        ['Pacote de férias em Seychelles', 'Seychelles', 'Seychelles', 2895.00, 14,
         'Duas semanas entre praias de areia branca e rochas de granito, com barco entre ilhas e snorkeling incluídos.',
         'assets/img/maldivas.jpg'],
        ['Pacote de férias em Phi Phi Islands', 'Phi Phi Islands', 'Tailândia', 965.00, 8,
         'Oito dias nas ilhas Phi Phi, com passeio de barco à baía de Maya Bay, snorkeling e tempo livre na praia.',
         'assets/img/bali.jpg'],
        ['Pacote Aventureiro', 'Serra e lagoas', 'Portugal', 150.00, 3,
         'Desfrute de dias de tranquilidade e paz com o nosso pacote relaxante na praia.',
         'assets/img/islandia.jpg'],
        ['Pacote Cultural na Cidade', 'Cidade histórica', 'Portugal', 100.00, 2,
         'Mergulhe na riqueza cultural de uma cidade encantadora com o nosso pacote cultural.',
         'assets/img/porto.jpg'],
        ['Pacote Relaxante na Praia', 'Praia', 'Portugal', 200.00, 4,
         'Desfrute de dias de tranquilidade e paz com o nosso pacote relaxante na praia.',
         'assets/img/amalfi.jpg'],
    ];
    $packageStmt = $pdo->prepare(
        'INSERT INTO packages (title, destination, country, price, duration_days, description, image_url)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($packages as $package) {
        $packageStmt->execute($package);
    }

    $reviews = [
        ['Mariana S.', 5, 'Reservei Santorini em cinco minutos e correu tudo como descrito. O pôr do sol em Oia vale cada euro.'],
        ['Tiago R.', 5, 'O pacote do Porto e Douro foi perfeito para um fim de semana prolongado. Hotel central e tudo organizado.'],
        ['Inês C.', 4, 'A viagem à Islândia foi incrível. Só faltou mais um dia para a lagoa glaciar, mas recomendo na mesma.'],
    ];
    $reviewStmt = $pdo->prepare('INSERT INTO reviews (name, rating, comment) VALUES (?, ?, ?)');
    foreach ($reviews as $review) {
        $reviewStmt->execute($review);
    }
}

// Cria o esquema e os dados iniciais apenas se a base ainda estiver vazia.
// Seguro para arranques concorrentes na mesma instância.
function travelgo_sqlite_ensure(PDO $pdo): void
{
    $exists = $pdo->query(
        "SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'users'"
    )->fetch();
    if ($exists !== false) {
        // Bases criadas por versões anteriores: acrescentar colunas novas.
        $columns = [
            'orders' => ['customer_name' => 'TEXT', 'phone' => 'TEXT', 'email' => 'TEXT',
                         'method' => 'TEXT', 'address' => 'TEXT'],
            'reviews' => ['user_id' => 'INTEGER'],
        ];
        foreach ($columns as $table => $add) {
            $have = array_column(
                $pdo->query("PRAGMA table_info($table)")->fetchAll(),
                'name'
            );
            foreach ($add as $column => $type) {
                if (!in_array($column, $have, true)) {
                    $pdo->exec("ALTER TABLE $table ADD COLUMN $column $type");
                }
            }
        }
        return;
    }

    $pdo->exec('BEGIN IMMEDIATE');
    try {
        $exists = $pdo->query(
            "SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'users'"
        )->fetch();
        if ($exists === false) {
            travelgo_sqlite_schema($pdo);
            travelgo_sqlite_seed_data($pdo);
        }
        $pdo->exec('COMMIT');
    } catch (Throwable $error) {
        $pdo->exec('ROLLBACK');
        throw $error;
    }
}
