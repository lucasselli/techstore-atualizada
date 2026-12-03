
<?php
require_once __DIR__ . '/includes/auth.php';

require_once 'conexao.php';
require_once 'includes/produto-imagem.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT pedido.id, pedido.data_pedido, pedido.valor_total, pedido.status
     FROM pedido
     INNER JOIN cliente ON cliente.id = pedido.cliente_id
     WHERE pedido.id = ? AND cliente.usuario_id = ?"
);

$stmt->execute([$id, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    header('Location: index.php');
    exit;
}

$itensStmt = $pdo->prepare(
    "SELECT item_pedido.quantidade,
            item_pedido.preco_unitario,
            produto.nome,
            produto.imagem,
            categoria.nome AS categoria_nome
     FROM item_pedido
     INNER JOIN produto ON produto.id = item_pedido.produto_id
      INNER JOIN categoria ON categoria.id = produto.categoria_id
     WHERE item_pedido.pedido_id = ?"
);

$itensStmt->execute([$id]);
$itens = $itensStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">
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

<main class="container secao">
    <h1>Compra realizada com sucesso!</h1>
    <p class="subtitulo">
        Seu pedido foi registrado na TechStore.
    </p>

    <h2>Pedido #<?= (int) $pedido['id'] ?></h2>

    <p>
        Data: <?= htmlspecialchars($pedido['data_pedido']) ?>
    </p>

    <p>
        Status: <?= htmlspecialchars($pedido['status']) ?>
    </p>

    <div class="tabela-container">
        <table class="tabela-produtos">
            <thead>
                <tr>
                    <th>Imagem</th>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço unitário</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><img class="tabela-imagem" src="<?= htmlspecialchars(imagemPadraoProduto(['imagem' => $item['imagem'], 'categoria_nome' => $item['categoria_nome'], 'nome' => $item['nome']])) ?>" alt=""></td>
                        <td><?= htmlspecialchars($item['nome']) ?></td>
                        <td><?= (int) $item['quantidade'] ?></td>
                        <td>
                            R$ <?= number_format(
                                (float) $item['preco_unitario'],
                                2,
                                ',',
                                '.'
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2>
        Total: R$ <?= number_format(
            (float) $pedido['valor_total'],
            2,
            ',',
            '.'
        ) ?>
    </h2>

    <a href="catalogo.php" class="btn">Continuar comprando</a>
</main>

<footer>
    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>

</body>
</html>
