<?php
// Alternativa de teste local sem MySQL: cria a base SQLite com o mesmo
// esquema e dados do seed.sql. O MySQL continua a ser o motor principal.
// Uso: DB_DRIVER=sqlite php database/setup-sqlite.php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Este script só corre na linha de comandos.');
}

$path = getenv('DB_SQLITE_PATH') ?: __DIR__ . '/travelgo.sqlite';
@unlink($path);

$pdo = new PDO('sqlite:' . $path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec(<<<'SQL'
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phone TEXT,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilizador',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE packages (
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
CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    total REAL NOT NULL,
    status TEXT NOT NULL DEFAULT 'pendente',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    package_id INTEGER REFERENCES packages(id) ON DELETE SET NULL,
    title TEXT NOT NULL,
    price REAL NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE favourites (
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    package_id INTEGER NOT NULL REFERENCES packages(id) ON DELETE CASCADE,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, package_id)
);
CREATE TABLE reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    rating INTEGER NOT NULL,
    comment TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
SQL);

// Utilizadores de demonstração, com hashes gerados na hora.
$userStmt = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
$userStmt->execute(['Administrador TravelGo', 'admin@travelgo.pt', '910000000', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
$userStmt->execute(['Cliente Demonstração', 'cliente@travelgo.pt', '920000000', password_hash('cliente123', PASSWORD_DEFAULT), 'utilizador']);

// Pacotes e avaliações: reutiliza o seed.sql, removendo o que é específico do MySQL.
$seed = file_get_contents(__DIR__ . '/seed.sql');
$seed = preg_replace('/^USE travelgo;$/m', '', $seed);
$seed = preg_replace('/^SET NAMES utf8mb4;$/m', '', $seed);
$seed = preg_replace('/INSERT INTO users.*?ON DUPLICATE KEY UPDATE[^;]*;/s', '', $seed);
$pdo->exec($seed);

echo "Base SQLite criada em $path\n";
