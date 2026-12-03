
<?php
require_once __DIR__ . '/includes/auth.php';

require_once 'conexao.php';
require_once 'includes/produto-imagem.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$stmtCliente = $pdo->prepare(
    "SELECT id FROM cliente WHERE usuario_id = ?"
);

$stmtCliente->execute([$_SESSION['usuario_id']]);
$cliente = $stmtCliente->fetch();

$pedidos = [];

if ($cliente) {
    $stmtPedidos = $pdo->prepare(
        "SELECT
            pedido.id AS pedido_id,
            pedido.data_pedido,
            pedido.valor_total,
            pedido.status,
            item_pedido.id AS item_id,
            item_pedido.quantidade,
            item_pedido.preco_unitario,
            produto.nome AS produto_nome,
            produto.imagem AS produto_imagem,
            categoria.nome AS categoria_nome
         FROM pedido
         LEFT JOIN item_pedido ON item_pedido.pedido_id = pedido.id
         LEFT JOIN produto ON produto.id = item_pedido.produto_id
         LEFT JOIN categoria ON categoria.id = produto.categoria_id
         WHERE pedido.cliente_id = ?
         ORDER BY pedido.data_pedido DESC, pedido.id DESC, item_pedido.id ASC"
    );

    $stmtPedidos->execute([$cliente['id']]);
    $resultados = $stmtPedidos->fetchAll();

    foreach ($resultados as $linha) {
        $id = $linha['pedido_id'];

        if (!isset($pedidos[$id])) {
            $pedidos[$id] = [
                'id' => $id,
                'data' => $linha['data_pedido'],
                'total' => $linha['valor_total'],
                'status' => $linha['status'],
                'itens' => []
            ];
        }

        if ($linha['item_id'] !== null) {
            $pedidos[$id]['itens'][] = [
                'produto' => $linha['produto_nome'],
                'imagem' => $linha['produto_imagem'],
                'categoria_nome' => $linha['categoria_nome'],
                'quantidade' => $linha['quantidade'],
                'preco' => $linha['preco_unitario']
            ];
        }
    }
}

function precoPedido($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function nomeStatusPedido($status)
{
    $nomes = [
        'pendente' => 'Pendente',
        'em_processamento' => 'Em processamento',
        'confirmado' => 'Confirmado',
        'enviado' => 'Enviado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado'
    ];

    return $nomes[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

function classeStatusPedido($status)
{
    $classes = [
        'pendente' => 'status-pendente',
        'em_processamento' => 'status-processamento',
        'confirmado' => 'status-confirmado',
        'enviado' => 'status-enviado',
        'concluido' => 'status-concluido',
        'cancelado' => 'status-cancelado'
    ];

    return $classes[$status] ?? 'status-pendente';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus pedidos | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">

    <style>
        .pedidos-container {
            max-width: 1000px;
            margin: 50px auto;
        }

        .pedido-card {
            background: #111a15;
            border: 1px solid #26372d;
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
        }

        .pedido-cabecalho {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .pedido-itens {
            border-top: 1px solid #26372d;
            padding-top: 15px;
        }

        .pedido-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
        }

        .pedido-total {
            text-align: right;
            margin-top: 20px;
            font-size: 20px;
        }

        .pedido-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .status-pendente {
            background: #44391b;
            color: #ffd76a;
        }

        .status-processamento {
            background: #183b52;
            color: #65c5ff;
        }

        .status-confirmado {
            background: #193b2b;
            color: #65e5a0;
        }

        .status-enviado {
            background: #302653;
            color: #c3a5ff;
        }

        .status-concluido {
            background: #173e2b;
            color: #36e58c;
        }

        .status-cancelado {
            background: #482222;
            color: #ff8585;
        }

        .sem-pedidos {
            padding: 35px;
            background: #111a15;
            border-radius: 12px;
            text-align: center;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            .pedido-item {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>

    <nav>
        <a href="index.php">Início</a>
        <a href="catalogo.php">Produtos</a>
        <a href="carrinho.php">Carrinho</a>
        <?= menuUsuarioTechStore() ?>
    </nav>
</header>

<main class="container secao pedidos-container">
    <span class="sobretitulo">TECHSTORE</span>
    <h1>Meus pedidos</h1>
    <p class="subtitulo">Consulte seu histórico de compras.</p>

    <?php if (empty($pedidos)): ?>
        <div class="sem-pedidos">
            <h2>Você ainda não realizou compras.</h2>
            <p>Seus pedidos aparecerão aqui depois da finalização.</p>
            <a href="catalogo.php" class="btn">Explorar produtos</a>
        </div>
    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>
            <div class="pedido-card">
                <div class="pedido-cabecalho">
                    <div>
                        <h2>Pedido #<?= (int) $pedido['id'] ?></h2>
                        <p>
                            Data:
                            <?= date('d/m/Y H:i', strtotime($pedido['data'])) ?>
                        </p>
                    </div>

                    <div>
                        <p>Status:</p>
                        <span class="pedido-status <?= htmlspecialchars(classeStatusPedido($pedido['status'])) ?>">
                            <?= htmlspecialchars(nomeStatusPedido($pedido['status'])) ?>
                        </span>
                    </div>
                </div>

                <div class="pedido-itens">
                    <h3>Produtos</h3>

                    <?php foreach ($pedido['itens'] as $item): ?>
                        <div class="pedido-item">
                            <span class="pedido-produto">
                                <img src="<?= htmlspecialchars(imagemPadraoProduto(['imagem' => $item['imagem'], 'categoria_nome' => $item['categoria_nome'], 'nome' => $item['produto']])) ?>" alt="">
                                <?= htmlspecialchars($item['produto']) ?>
                                (<?= (int) $item['quantidade'] ?>x)
                            </span>

                            <strong>
                                <?= precoPedido(
                                    $item['preco'] * $item['quantidade']
                                ) ?>
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pedido-total">
                    Total:
                    <strong><?= precoPedido($pedido['total']) ?></strong>
                </div>
            </div>
        <?php endforeach; ?>

    <?php endif; ?>

    <p style="margin-top: 25px;">
        <a href="minha-conta.php" class="btn btn-secundario">
            Voltar para minha conta
        </a>
    </p>
</main>

</body>
</html>
