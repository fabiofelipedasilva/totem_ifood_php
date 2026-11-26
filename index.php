<?php
require __DIR__ . '/config.php';

$mensagem = '';
$tipoMensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim((string)($_POST['numero'] ?? ''));

    if ($numero === '' || !preg_match('/^[0-9A-Za-z-]{1,20}$/', $numero)) {
        $mensagem = 'Digite um número de pedido válido (até 20 caracteres).';
        $tipoMensagem = 'erro';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO pedidos (numero, status, criado_em)
                VALUES (:numero, 'aguardando', :criado_em)
            ");
            $stmt->execute([
                ':numero' => strtoupper($numero),
                ':criado_em' => date('Y-m-d H:i:s')
            ]);
            $mensagem = 'Pedido registrado! Aguarde a liberação no painel.';
            $tipoMensagem = 'sucesso';
        } catch (PDOException $e) {
            if (str_contains(strtolower($e->getMessage()), 'unique')) {
                $mensagem = 'Esse pedido já está registrado no sistema.';
            } else {
                $mensagem = 'Não foi possível registrar o pedido. Tente novamente.';
            }
            $tipoMensagem = 'erro';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Totem de Entregadores</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="pagina-totem">
    <main class="cartao totem">
        <div class="icone">🛵</div>
        <p class="etiqueta">ÁREA DE RETIRADA</p>
        <h1>Totem do entregador</h1>
        <p class="descricao">Digite o número do seu pedido para entrar na fila de retirada.</p>

        <?php if ($mensagem): ?>
            <div class="alerta <?= h($tipoMensagem) ?>"><?= h($mensagem) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php" autocomplete="off">
            <label for="numero">Número do pedido</label>
            <input
                type="text"
                id="numero"
                name="numero"
                placeholder="Ex.: 1234"
                maxlength="20"
                required
                autofocus
            >
            <button type="submit" class="botao botao-azul">ENTRAR NA FILA</button>
        </form>

        <p class="rodape">Após registrar, acompanhe o painel para saber quando seu pedido estiver pronto.</p>
    </main>
    <nav class="atalhos">
        <a href="cozinha.php">Área da cozinha</a>
        <a href="painel.php">Painel de retirada</a>
    </nav>
</body>
</html>
