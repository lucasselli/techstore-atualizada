

<?php
require_once __DIR__ . '/includes/auth.php';

require_once 'conexao.php';
require_once 'includes/produto-imagem.php';

$carrinho = $_SESSION['carrinho'] ?? [];
$produtos = [];
$total = 0;

if (!empty($carrinho)) {
    $ids = array_keys($carrinho);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT produto.id, produto.nome, produto.preco, produto.quantidade, produto.imagem,
                categoria.nome AS categoria_nome
         FROM produto
         INNER JOIN categoria ON categoria.id = produto.categoria_id
         WHERE produto.id IN ($marcadores)"
    );

    $stmt->execute($ids);
    $produtos = $stmt->fetchAll();
}

foreach ($produtos as $produto) {
    $id = (int) $produto['id'];
    $quantidade = (int) ($carrinho[$id] ?? 0);
    $preco = (float) $produto['preco'];

    $total += $preco * $quantidade;
}

function precoFormatado($valor)
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu carrinho | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">


</head>
<body>

<header>
    <a href="index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>

    <nav>
        <a href="index.php">Início</a>
        <a href="catalogo.php">Produtos</a>
        
        <a href="carrinho.php" class="ativo">Carrinho</a>
        <?= menuUsuarioTechStore() ?>
    </nav>
</header>

<main class="container secao carrinho-container">
    <span class="sobretitulo">TECHSTORE</span>
    <h1>Meu carrinho</h1>
    <p class="subtitulo">Confira os produtos escolhidos.</p>

    <?php if (!empty($_SESSION['mensagem_carrinho'])): ?>
        <p class="mensagem-carrinho" role="alert">
            <?= htmlspecialchars($_SESSION['mensagem_carrinho']) ?>
        </p>
        <?php unset($_SESSION['mensagem_carrinho']); ?>
    <?php endif; ?>

    <?php if (empty($produtos)): ?>
        <div class="carrinho-vazio">
            <div class="carrinho-vazio-icone">🛒</div>
            <span class="sobretitulo">SEU CARRINHO</span>
            <h2>Seu carrinho está vazio.</h2>
            <p>Explore nosso catálogo e encontre seu próximo upgrade.</p>
            <a href="catalogo.php" class="btn">Explorar produtos</a>
        </div>
    <?php else: ?>

        <?php foreach ($produtos as $produto): ?>
            <?php
            $id = (int) $produto['id'];
            $quantidade = (int) ($carrinho[$id] ?? 0);
            $subtotal = (float) $produto['preco'] * $quantidade;
            ?>

            <div class="carrinho-item">
                <div class="carrinho-produto">
                    <img src="<?= htmlspecialchars(imagemPadraoProduto($produto)) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                    <div class="carrinho-produto-detalhe"><strong><?= htmlspecialchars($produto['nome']) ?></strong><span><?= htmlspecialchars($produto['categoria_nome'] ?? 'Tecnologia') ?></span><small>Produto selecionado para seu setup</small></div>
                </div>

                <div class="carrinho-preco-unitario"><span>Preço unitário</span><strong><?= precoFormatado($produto['preco']) ?></strong></div>

                <form action="carrinho-atualizar.php" method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <label class="quantidade-label">Quantidade
                        <input type="number" name="quantidade" value="<?= $quantidade ?>" min="1" max="<?= (int) $produto['quantidade'] ?>" required>
                    </label>
                    <button type="submit" class="btn btn-secundario btn-atualizar">Atualizar</button>
                </form>

                <div>
                    <strong><?= precoFormatado($subtotal) ?></strong>
                </div>

                <form action="carrinho-remover.php" method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn-remover">Remover</button>
                </form>
            </div>
        <?php endforeach; ?>

        <div class="resumo-carrinho">
            <div class="resumo-cabecalho"><span class="sobretitulo">RESUMO DO PEDIDO</span><h2>Resumo da compra</h2></div>
            <div class="resumo-linha"><span>Subtotal dos produtos</span><strong><?= precoFormatado($total) ?></strong></div>
            <div class="resumo-linha"><span>Entrega</span><strong>A combinar</strong></div>
            <div class="resumo-linha resumo-total"><span>Total</span><strong><?= precoFormatado($total) ?></strong></div>
            <p class="resumo-observacao">O valor da entrega será combinado conforme a forma de envio.</p>

            <div class="acoes-carrinho">
                <a href="catalogo.php" class="btn btn-secundario">
                    Continuar comprando
                </a>

                <form action="finalizar-compra.php" method="POST">
                    <button type="submit" class="btn">
                        Finalizar compra
                    </button>
                </form>
            </div>
        </div>

    <?php endif; ?>
</main>

<footer>
    <a href="index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>

</body>
</html>
