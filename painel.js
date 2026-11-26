async function atualizarPainel() {
    const lista = document.getElementById('lista-prontos');
    const atualizacao = document.getElementById('ultima-atualizacao');

    try {
        const resposta = await fetch('api_pedidos.php?tempo=' + Date.now(), {
            cache: 'no-store'
        });

        if (!resposta.ok) {
            throw new Error('Falha ao consultar os pedidos.');
        }

        const pedidos = await resposta.json();
        lista.replaceChildren();

        if (pedidos.length === 0) {
            const vazio = document.createElement('div');
            vazio.className = 'vazio vazio-painel';
            vazio.textContent = 'Nenhum pedido liberado no momento.';
            lista.appendChild(vazio);
        } else {
            pedidos.forEach((pedido) => {
                const cartao = document.createElement('article');
                cartao.className = 'cartao-painel-pronto';

                const status = document.createElement('span');
                status.className = 'status-pronto';
                status.textContent = 'PRONTO PARA RETIRAR';

                const numero = document.createElement('strong');
                numero.className = 'numero-painel';
                numero.textContent = pedido.numero;

                cartao.append(status, numero);
                lista.appendChild(cartao);
            });
        }

        atualizacao.textContent = 'Última atualização: ' +
            new Date().toLocaleTimeString('pt-BR');
    } catch (erro) {
        atualizacao.textContent = 'Não foi possível atualizar. Verifique a conexão com o servidor.';
    }
}

atualizarPainel();
setInterval(atualizarPainel, 3000);
