<?php
// Ligação à base de dados com PDO.
// MySQL é o motor principal, fiel ao projeto original.
// O SQLite (DB_DRIVER=sqlite) serve para teste local e para a demo no
// Vercel, onde a base é criada e semeada automaticamente em /tmp.

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (DB_DRIVER === 'sqlite') {
        $directory = dirname(DB_SQLITE_PATH);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        $pdo = new PDO('sqlite:' . DB_SQLITE_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA busy_timeout = 5000');
        require_once __DIR__ . '/sqlite-seed.php';
        travelgo_sqlite_ensure($pdo);
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    return $pdo;
}
