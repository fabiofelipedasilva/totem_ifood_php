<?php
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$stmt = $pdo->query("
    SELECT numero, status, pronto_em
    FROM pedidos
    WHERE status = 'pronto'
    ORDER BY pronto_em ASC
");
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
