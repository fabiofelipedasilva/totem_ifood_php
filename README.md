# Totem iFood (PHP)

Sistema web em PHP para autoatendimento/totem de pedidos, acompanhamento/gestão de pedidos e operação de cozinha, com persistência em SQLite.

## Estrutura do Projeto

- `index.php` — Interface principal do sistema/totem para clientes ou entrada da aplicação.
- `painel.php` e `painel.js` — Painel de acompanhamento/gestão de pedidos e interações dinâmicas no navegador.
- `cozinha.php` — Tela/fluxo operacional voltado para a cozinha.
- `api_pedidos.php` — Endpoint/API para consulta e manipulação de dados de pedidos.
- `acao_pedido.php` — Processamento de ações sobre os pedidos (ex.: atualização de status/fluxo).
- `config.php` — Configurações gerais da aplicação e conexão com o banco de dados.
- `database.sqlite` — Banco de dados local SQLite utilizado pelo projeto.
- `style.css` — Estilos visuais da interface.
- `LEIA-ME.txt` — Notas/instruções iniciais do repositório.

## Como Executar Localmente

1. Certifique-se de ter o **PHP** (com suporte a **PDO SQLite** / **SQLite3**) instalado no ambiente.
2. Revise as configurações em `config.php`, se necessário.
3. Na raiz do projeto, inicie o servidor embutido do PHP:

   ```bash
   php -S localhost:8000


4. Acesse no navegador:

Aplicação principal: `http://localhost:8000/index.php`

Painel: `http://localhost:8000/painel.php`

Cozinha: `http://localhost:8000/cozinha.php`



Observações:

O projeto utiliza database.sqlite, o que facilita rodar localmente sem necessidade de configurar um servidor MySQL/PostgreSQL externo.

A ajustar conforme o código: detalhar fluxos específicos de status de pedidos, autenticação/permissões (se houver) e eventuais integrações externas.
