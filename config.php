<?php
declare(strict_types=1);

/*
 * Configuração e conexão com o banco SQLite.
 * O arquivo database.sqlite será criado automaticamente nesta pasta.
 */
date_default_timezone_set('America/Sao_Paulo');

$dbFile = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pedidos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            numero TEXT NOT NULL UNIQUE,
            status TEXT NOT NULL DEFAULT 'aguardando',
            criado_em TEXT NOT NULL,
            pronto_em TEXT DEFAULT NULL,
            retirado_em TEXT DEFAULT NULL
        )
    ");
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados. Verifique se a extensão PDO_SQLite está habilitada no PHP.');
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
