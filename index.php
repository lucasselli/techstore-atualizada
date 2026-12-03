
<?php
require_once __DIR__ . '/includes/auth.php';
require_once 'conexao.php';
require_once 'includes/produto-imagem.php';
require_once 'includes/categorias.php';

garantirCategoriasPadrao($pdo);

$categoriasHome = $pdo->query(
    "SELECT c.id, c.nome, c.descricao, COUNT(p.id) AS total_produtos
     FROM categoria c
     LEFT JOIN produto p ON p.categoria_id = c.id AND p.ativo = 1
     GROUP BY c.id, c.nome, c.descricao
     ORDER BY c.nome
     LIMIT 8"
)->fetchAll();

$produtosDestaque = $pdo->query(
    "SELECT produto.id, produto.nome, produto.descricao, produto.preco,
            produto.quantidade, produto.imagem, categoria.nome AS categoria_nome
     FROM produto
     INNER JOIN categoria ON categoria.id = produto.categoria_id
     WHERE produto.ativo = 1
     ORDER BY produto.id DESC
     LIMIT 4"
)->fetchAll();

function precoDestaque($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TechStore: hardware, periféricos e tecnologia para elevar o desempenho do seu setup.">
    <title>TechStore | Tecnologia e Performance</title>
    <link rel="stylesheet" href="assets/css/style.css?v=26">
</head>
<body>

<header>
    <a href="index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>

    <nav>
        <a href="index.php" class="ativo">Início</a>
        <a href="catalogo.php">Produtos</a>
        
        <a href="carrinho.php">Carrinho</a>
        <?= menuUsuarioTechStore() ?>
    </nav>
</header>

<main>
    <section class="hero hero-premium">
        <div class="container hero-premium-container">
            <div class="hero-copy">
                <span class="etiqueta hero-eyebrow">
                    <span class="eyebrow-pulse"></span>
                    TECNOLOGIA <i>•</i> PERFORMANCE <i>•</i> QUALIDADE
                </span>

                <h1>
                    Seu próximo nível de
                    <span class="hero-gradient">performance</span>
                    <span class="hero-heading-last">começa aqui.</span>
                </h1>

                <p>
                    Componentes, periféricos e tecnologia para tirar seus projetos do papel
                    e levar sua experiência a outro nível.
                </p>

                <div class="hero-actions">
                    <a href="catalogo.php" class="btn hero-cta">
                        Explorar produtos <span aria-hidden="true">↗</span>
                    </a>
                    <a href="#categorias-techstore" class="hero-secondary">
                        Descobrir categorias <span aria-hidden="true">↓</span>
                    </a>
                </div>

                <div class="destaques hero-stats">
                    <div>
                        <strong>Performance</strong>
                        <span>Peças para ir além</span>
                    </div>
                    <div>
                        <strong>Seu estilo</strong>
                        <span>Monte do seu jeito</span>
                    </div>
                    <div>
                        <strong>TechStore</strong>
                        <span>Tecnologia ao seu alcance</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="hero-visual-orbit orbit-one"></div>
                <div class="hero-visual-orbit orbit-two"></div>
                <div class="hero-visual-glow"></div>
                <div class="hero-visual-grid"></div>
                <div class="hero-visual-image">
                    <img src="assets/img/techstore-hero.svg" alt="">
                </div>
                <div class="hero-floating-tag tag-top">
                    <span class="tag-icon">⚡</span>
                    <span><b>POWER UP</b><small>Seu próximo nível</small></span>
                </div>
                <div class="hero-floating-tag tag-bottom">
                    <span class="tag-status"></span>
                    <span><b>TECHSTORE</b><small>Performance em cada detalhe</small></span>
                </div>
                <div class="hero-visual-caption">BUILT FOR PERFORMANCE <span>/// 2026</span></div>
            </div>
        </div>
    </section>

    <section class="secao container" id="categorias-techstore">
        <div class="secao-cabecalho">
            <div>
                <span class="sobretitulo">ENCONTRE O QUE PRECISA</span>
                <h2>Explore a TechStore</h2>
                <p class="subtitulo">
                    Tecnologia selecionada para montar, atualizar e transformar seu setup.
                </p>
            </div>

            <a href="catalogo.php" class="link-ver">
                Ver produtos <span>→</span>
            </a>
        </div>

        <div class="grade-categorias grade-categorias-home">
            <?php foreach ($categoriasHome as $categoria): ?>
                <a class="categoria-card" href="catalogo.php?categoria=<?= (int) $categoria['id'] ?>">
                    <div class="categoria-imagem">
                        <img src="<?= htmlspecialchars(imagemCategoriaTechStore($categoria['nome'])) ?>"
                             alt="<?= htmlspecialchars($categoria['nome']) ?>"
                             onerror="this.onerror=null;this.src='assets/img/produtos/armazenamento.png'">
                    </div>
                    <div class="categoria-info">
                        <span class="sobretitulo">EXPLORE A CATEGORIA</span>
                        <h2><?= htmlspecialchars($categoria['nome']) ?></h2>
                        <p><?= htmlspecialchars($categoria['descricao'] ?? 'Encontre os produtos ideais para seu setup.') ?></p>
                        <span class="categoria-total"><?= (int) $categoria['total_produtos'] ?> produto(s)</span>
                        <span class="categoria-link">Ver produtos →</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="secao container produtos-destaque">
        <div class="secao-cabecalho">
            <div>
                <span class="sobretitulo">SELEÇÃO TECHSTORE</span>
                <h2>Produtos em destaque</h2>
                <p class="subtitulo">Confira alguns dos componentes disponíveis em nossa loja.</p>
            </div>
            <a href="catalogo.php" class="link-ver">Ver catálogo →</a>
        </div>

        <?php if (!empty($produtosDestaque)): ?>
            <div class="grade-produtos">
                <?php foreach ($produtosDestaque as $produto): ?>
                    <article class="produto-card">
                        <a class="produto-imagem" href="catalogo.php">
                            <img src="<?= htmlspecialchars(imagemPadraoProduto($produto)) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                        </a>
                        <div class="produto-info">
                            <span class="produto-categoria"><?= htmlspecialchars($produto['categoria_nome']) ?></span>
                            <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                            <p><?= htmlspecialchars($produto['descricao'] ?? '') ?></p>
                            <div class="produto-rodape">
                                <strong><?= precoDestaque($produto['preco']) ?></strong>
                                <a href="catalogo.php" class="btn btn-pequeno">Ver produto</a>
                            </div>
                            <?php if ((int) $produto['quantidade'] > 0): ?>
                                <span class="produto-estoque">Disponível em estoque</span>
                            <?php else: ?>
                                <span class="produto-esgotado">Indisponível</span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="vazio-produtos">
                <p>Os produtos cadastrados aparecerão aqui.</p>
                <a href="catalogo.php" class="btn">Ver catálogo</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="chamada container">
        <div>
            <span class="sobretitulo">SEU PRÓXIMO UPGRADE COMEÇA AQUI</span>
            <h2>Monte um setup à sua altura.</h2>
            <p>
                Explore nossas categorias e encontre as peças
                ideais para o seu próximo projeto.
            </p>
        </div>

        <a href="catalogo.php" class="btn">Conhecer catálogo →</a>
    </section>
</main>

<footer>
    <a href="index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>

    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>

</body>
</html>
