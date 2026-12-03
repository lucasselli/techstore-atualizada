<?php
require_once __DIR__ . '/includes/auth.php';
require_once 'conexao.php';
require_once 'includes/categorias.php';

garantirCategoriasPadrao($pdo);

$categorias = $pdo->query(
    "SELECT c.id, c.nome, c.descricao, COUNT(p.id) AS total_produtos
     FROM categoria c
     LEFT JOIN produto p ON p.categoria_id = c.id AND p.ativo = 1
     GROUP BY c.id, c.nome, c.descricao
     ORDER BY c.nome"
)->fetchAll();

$categoriaSelecionada = null;
if (isset($_GET['categoria']) && filter_var($_GET['categoria'], FILTER_VALIDATE_INT)) {
    $stmt = $pdo->prepare('SELECT id, nome, descricao FROM categoria WHERE id = ?');
    $stmt->execute([(int) $_GET['categoria']]);
    $categoriaSelecionada = $stmt->fetch() ?: null;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $categoriaSelecionada ? htmlspecialchars($categoriaSelecionada['nome']) : 'Categorias' ?> | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">
</head>
<body>

<header>
    <a href="index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <nav>
        <a href="index.php">Início</a>
        <a href="catalogo.php" class="ativo">Produtos</a>
        
        <a href="carrinho.php">Carrinho</a>
        <?= menuUsuarioTechStore() ?>
    </nav>
</header>

<main class="container secao">
    <?php if ($categoriaSelecionada): ?>
        <div class="secao-cabecalho">
            <div>
                <span class="sobretitulo">CATEGORIA TECHSTORE</span>
                <h1><?= htmlspecialchars($categoriaSelecionada['nome']) ?></h1>
                <p class="subtitulo"><?= htmlspecialchars($categoriaSelecionada['descricao'] ?? 'Confira os produtos desta categoria.') ?></p>
            </div>
            <a href="catalogo.php" class="btn btn-secundario">← Todas as categorias</a>
        </div>
        <p id="mensagem" role="status"></p>
        <div id="lista-produtos" class="grade-produtos grade-catalogo" data-admin="<?= usuarioEhAdmin() ? '1' : '0' ?>" data-categoria="<?= (int) $categoriaSelecionada['id'] ?>">
            <div class="vazio-produtos">Carregando produtos...</div>
        </div>
    <?php else: ?>
        <div class="secao-cabecalho">
            <div>
                <span class="sobretitulo">EXPLORE POR CATEGORIA</span>
                <h1>Catálogo de produtos</h1>
                <p class="subtitulo">Escolha uma categoria para encontrar exatamente o que procura.</p>
            </div>
            <?php if (usuarioEhAdmin()): ?><a href="produto-novo.php" class="btn">Cadastrar produto +</a><?php endif; ?>
        </div>

        <div class="grade-categorias">
            <?php foreach ($categorias as $categoria): ?>
                <a class="categoria-card" href="catalogo.php?categoria=<?= (int) $categoria['id'] ?>">
                    <div class="categoria-imagem">
                        <img src="<?= htmlspecialchars(imagemCategoriaTechStore($categoria['nome'])) ?>"
                             alt="<?= htmlspecialchars($categoria['nome']) ?>"
                             onerror="this.onerror=null;this.src='assets/img/produtos/armazenamento.png'">
                    </div>
                    <div class="categoria-info">
                        <span class="sobretitulo">CATEGORIA</span>
                        <h2><?= htmlspecialchars($categoria['nome']) ?></h2>
                        <p><?= htmlspecialchars($categoria['descricao'] ?? 'Confira os produtos disponíveis nesta categoria.') ?></p>
                        <span class="categoria-total"><?= (int) $categoria['total_produtos'] ?> produto(s)</span>
                        <span class="categoria-link">Ver produtos →</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <a href="index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>

<?php if ($categoriaSelecionada): ?>
<script src="assets/js/catalogo.js?v=22"></script>
<?php endif; ?>
</body>
</html>
