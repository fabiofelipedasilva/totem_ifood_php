<?php
require __DIR__ . '/config.php';

$aguardando = $pdo->query("SELECT * FROM pedidos WHERE status = 'aguardando' ORDER BY id ASC")->fetchAll();
$prontos = $pdo->query("SELECT * FROM pedidos WHERE status = 'pronto' ORDER BY pronto_em ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel da Cozinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topo">
        <div>
            <p class="etiqueta">CONTROLE INTERNO</p>
            <h1>Área da cozinha</h1>
        </div>
        <a class="link-topo" href="index.php">Abrir totem</a>
    </header>

    <main class="conteudo-cozinha">
        <section>
            <div class="titulo-secao">
                <h2>Pedidos aguardando preparo</h2>
                <span class="contador"><?= count($aguardando) ?></span>
            </div>

            <?php if (!$aguardando): ?>
                <div class="vazio">Nenhum pedido aguardando.</div>
            <?php else: ?>
                <div class="lista-pedidos">
                    <?php foreach ($aguardando as $pedido): ?>
                        <article class="pedido pedido-pendente">
                            <div>
                                <span class="legenda-pedido">PEDIDO</span>
                                <strong class="numero-pedido"><?= h($pedido['numero']) ?></strong>
                                <small>Na fila desde <?= h(date('H:i', strtotime($pedido['criado_em']))) ?></small>
                            </div>
                            <form method="post" action="acao_pedido.php">
                                <input type="hidden" name="id" value="<?= (int)$pedido['id'] ?>">
                                <input type="hidden" name="acao" value="pronto">
                                <button class="botao botao-verde" type="submit">Marcar como pronto</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="secao-prontos">
            <div class="titulo-secao">
                <h2>Pedidos prontos para retirada</h2>
                <span class="contador contador-verde"><?= count($prontos) ?></span>
            </div>

            <?php if (!$prontos): ?>
                <div class="vazio">Nenhum pedido pronto no momento.</div>
            <?php else: ?>
                <div class="lista-pedidos">
                    <?php foreach ($prontos as $pedido): ?>
                        <article class="pedido pedido-pronto">
                            <div>
                                <span class="legenda-pedido">PRONTO PARA RETIRAR</span>
                                <strong class="numero-pedido"><?= h($pedido['numero']) ?></strong>
                                <small>Liberado às <?= h(date('H:i', strtotime($pedido['pronto_em']))) ?></small>
                            </div>
                            <form method="post" action="acao_pedido.php" onsubmit="return confirm('Confirmar que o pedido foi retirado?');">
                                <input type="hidden" name="id" value="<?= (int)$pedido['id'] ?>">
                                <input type="hidden" name="acao" value="retirado">
                                <button class="botao botao-cinza" type="submit">Marcar como retirado</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        <p class="nota-atualizacao">Atualize esta página para visualizar novos pedidos.</p>
    </main>
</body>
</html>
