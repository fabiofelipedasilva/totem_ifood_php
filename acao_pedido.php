<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cozinha.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$acao = (string)($_POST['acao'] ?? '');

if ($id) {
    if ($acao === 'pronto') {
        $stmt = $pdo->prepare("
            UPDATE pedidos
            SET status = 'pronto', pronto_em = :agora
            WHERE id = :id AND status = 'aguardando'
        ");
        $stmt->execute([':agora' => date('Y-m-d H:i:s'), ':id' => $id]);
    } elseif ($acao === 'retirado') {
        $stmt = $pdo->prepare("
            UPDATE pedidos
            SET status = 'retirado', retirado_em = :agora
            WHERE id = :id AND status = 'pronto'
        ");
        $stmt->execute([':agora' => date('Y-m-d H:i:s'), ':id' => $id]);
    }
}

header('Location: cozinha.php');
exit;
