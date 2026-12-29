<?php
// Alternativa de teste local sem MySQL: cria a base SQLite com o mesmo
// esquema e dados do seed.sql. O MySQL continua a ser o motor principal.
// Uso: DB_DRIVER=sqlite php database/setup-sqlite.php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Este script só corre na linha de comandos.');
}

require_once __DIR__ . '/../includes/sqlite-seed.php';

$path = getenv('DB_SQLITE_PATH') ?: __DIR__ . '/travelgo.sqlite';
@unlink($path);

$pdo = new PDO('sqlite:' . $path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

travelgo_sqlite_schema($pdo);
travelgo_sqlite_seed_data($pdo);

echo "Base SQLite criada em $path\n";
