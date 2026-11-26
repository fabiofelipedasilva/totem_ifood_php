<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel de Pedidos Prontos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="pagina-painel">
    <header class="topo topo-painel">
        <div>
            <p class="etiqueta">RETIRADA DE PEDIDOS</p>
            <h1>Pedidos prontos</h1>
            <p class="subtitulo-painel">Confira abaixo os pedidos liberados para retirada.</p>
        </div>
        <span class="indicador-online"><i></i> Atualização automática</span>
    </header>

    <main class="painel-conteudo">
        <div class="mensagem-painel">
            <span class="bolinha-verde"></span>
            <span>O pedido em verde já pode ser retirado!</span>
        </div>
        <div id="lista-prontos" class="grade-pedidos" aria-live="polite">
            <div class="vazio">Carregando pedidos...</div>
        </div>
        <p class="ultima-atualizacao" id="ultima-atualizacao">Conectando ao sistema...</p>
    </main>

    <script src="painel.js"></script>
</body>
</html>
