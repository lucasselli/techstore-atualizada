
<?php
require_once __DIR__ . '/includes/auth.php';
exigirAdministrador('catalogo.php');
require_once 'conexao.php';

$stmt = $pdo->query("SELECT id, nome FROM categoria ORDER BY nome");
$categorias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar produto | TechStore</title>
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
    <div class="secao-cabecalho">
        <div>
            <span class="sobretitulo">GERENCIAMENTO</span>
            <h1>Cadastrar produto</h1>
            <p class="subtitulo">Preencha os dados do novo produto.</p>
        </div>
    </div>

    <form id="form-produto" class="form-produto">
        <label for="categoria_id">Categoria</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Selecione uma categoria</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>">
                    <?= htmlspecialchars($categoria['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nome">Nome do produto</label>
        <input type="text" id="nome" name="nome" maxlength="120" required>

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" maxlength="255"></textarea>

        <label for="preco">Preço (R$)</label>
        <input type="number" id="preco" name="preco" min="0" step="0.01" required>

        <label for="quantidade">Quantidade em estoque</label>
        <input type="number" id="quantidade" name="quantidade" min="0" step="1" required>

        <label for="imagem">Caminho da imagem (opcional)</label>
        <input type="text" id="imagem" name="imagem" maxlength="255">

        <button type="submit" class="btn">Salvar produto</button>
        <a href="catalogo.php" class="btn btn-secundario">Voltar ao catálogo</a>

        <p id="mensagem" role="status"></p>
    </form>
</main>

<footer>
    <a href="index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>

<script src="assets/js/produto-form.js"></script>
</body>
</html>
