<?php
require_once __DIR__ . '/includes/auth.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$nome = (string) ($_SESSION['usuario_nome'] ?? 'Cliente');
$email = (string) ($_SESSION['usuario_email'] ?? '');
$tipo = (string) ($_SESSION['usuario_tipo'] ?? 'cliente');
$inicial = mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha conta | TechStore</title>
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

<main class="container secao conta-pagina">
    <div class="conta-cabecalho">
        <div>
            <span class="sobretitulo">ÁREA DO CLIENTE</span>
            <h1>Minha conta</h1>
            <p class="subtitulo">Gerencie seus dados e acompanhe suas compras na TechStore.</p>
        </div>
        <a href="catalogo.php" class="btn">Continuar comprando</a>
    </div>

    <section class="conta-boasvindas">
        <div class="conta-avatar"><?= htmlspecialchars($inicial) ?></div>
        <div>
            <span class="conta-legenda">BEM-VINDO DE VOLTA</span>
            <h2><?= htmlspecialchars($nome) ?></h2>
            <p><?= htmlspecialchars($email) ?></p>
        </div>
        <span class="conta-selo">Conta <?= htmlspecialchars(ucfirst($tipo)) ?></span>
    </section>

    <div class="conta-grade">
        <section class="conta-painel conta-dados">
            <div class="conta-titulo-bloco">
                <div><span class="sobretitulo">PERFIL</span><h2>Seus dados</h2></div>
                <span class="conta-icone">◉</span>
            </div>
            <div class="conta-dado"><span>Nome completo</span><strong><?= htmlspecialchars($nome) ?></strong></div>
            <div class="conta-dado"><span>E-mail</span><strong><?= htmlspecialchars($email) ?></strong></div>
            <div class="conta-dado"><span>Tipo de conta</span><strong><?= htmlspecialchars(ucfirst($tipo)) ?></strong></div>
        </section>

        <section class="conta-painel conta-acessos">
            <div class="conta-titulo-bloco"><div><span class="sobretitulo">ACESSO RÁPIDO</span><h2>Minha área</h2></div></div>
            <a class="conta-link" href="meus-pedidos.php"><span class="conta-link-icone">▤</span><span><strong>Meus pedidos</strong><small>Consulte compras e acompanhe os status</small></span><b>→</b></a>
            <a class="conta-link" href="catalogo.php"><span class="conta-link-icone">▦</span><span><strong>Explorar produtos</strong><small>Encontre seu próximo upgrade</small></span><b>→</b></a>
            <a class="conta-link" href="carrinho.php"><span class="conta-link-icone">🛒</span><span><strong>Meu carrinho</strong><small>Confira os itens selecionados</small></span><b>→</b></a>
        </section>
    </div>

    <div class="conta-rodape"><span>Suas informações são utilizadas para identificar sua conta e suas compras.</span><a href="logout.php" class="btn btn-secundario">Sair da conta</a></div>
</main>

<footer>
    <a href="index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <p>Tecnologia para ir além.</p>
    <span class="copyright">TechStore © 2026 — Projeto acadêmico.</span>
</footer>
</body>
</html>
