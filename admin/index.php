<?php
require_once __DIR__ . '/../includes/auth.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}

require_once '../conexao.php';

$totalProdutos = (int) $pdo->query("SELECT COUNT(*) FROM produto WHERE ativo = 1")->fetchColumn();
$totalClientes = (int) $pdo->query("SELECT COUNT(*) FROM usuario WHERE tipo = 'cliente'")->fetchColumn();
$totalPedidos = (int) $pdo->query("SELECT COUNT(*) FROM pedido")->fetchColumn();
$totalPendentes = (int) $pdo->query("SELECT COUNT(*) FROM pedido WHERE status = 'pendente'")->fetchColumn();
$estoqueBaixo = (int) $pdo->query("SELECT COUNT(*) FROM produto WHERE ativo = 1 AND quantidade <= 5")->fetchColumn();
$totalVendido = (float) $pdo->query("SELECT COALESCE(SUM(valor_total), 0) FROM pedido WHERE status <> 'cancelado'")->fetchColumn();
$ultimosPedidos = $pdo->query("SELECT pedido.id, pedido.data_pedido, pedido.valor_total, pedido.status, usuario.nome AS cliente_nome FROM pedido INNER JOIN cliente ON cliente.id = pedido.cliente_id INNER JOIN usuario ON usuario.id = cliente.usuario_id ORDER BY pedido.data_pedido DESC, pedido.id DESC LIMIT 5")->fetchAll();
$produtosEstoque = $pdo->query("SELECT nome, quantidade FROM produto WHERE ativo = 1 ORDER BY quantidade ASC, nome ASC LIMIT 5")->fetchAll();
function precoAdmin($valor) { return 'R$ ' . number_format((float) $valor, 2, ',', '.'); }
function statusAdmin($status) { return ucfirst(str_replace('_', ' ', (string) $status)); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel administrativo | TechStore</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=23">
</head>
<body>
<header>
    <a href="../index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>
    <nav><a href="index.php" class="ativo">Painel</a><a href="pedidos.php">Pedidos</a><a href="../catalogo.php">Loja</a><a href="../logout.php">Sair</a><span class="admin-usuario-logado">⚡ <?= htmlspecialchars($_SESSION["usuario_nome"] ?? "Admin") ?> <small>ADMIN</small></span>
    </nav>
</header>
<main class="container secao admin-container">
    <div class="admin-boasvindas">
        <div><span class="sobretitulo">CENTRAL DE OPERAÇÕES</span><h1>Painel administrativo</h1><p class="subtitulo">Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Administrador') ?>. Aqui está o resumo da sua loja.</p></div>
        <a href="../produto-novo.php" class="btn">＋ Cadastrar produto</a>
    </div>
    <section class="admin-resumo">
        <article class="admin-indicador"><span class="admin-indicador-icone">▦</span><span class="admin-indicador-label">Produtos ativos</span><strong><?= $totalProdutos ?></strong><small>Itens disponíveis no catálogo</small></article>
        <article class="admin-indicador"><span class="admin-indicador-icone">♙</span><span class="admin-indicador-label">Clientes cadastrados</span><strong><?= $totalClientes ?></strong><small>Contas de clientes</small></article>
        <article class="admin-indicador"><span class="admin-indicador-icone">▤</span><span class="admin-indicador-label">Pedidos recebidos</span><strong><?= $totalPedidos ?></strong><small><?= $totalPendentes ?> aguardando atendimento</small></article>
        <article class="admin-indicador admin-indicador-destaque"><span class="admin-indicador-icone">R$</span><span class="admin-indicador-label">Vendas não canceladas</span><strong><?= precoAdmin($totalVendido) ?></strong><small>Valor total dos pedidos</small></article>
    </section>
    <div class="admin-alertas">
        <div class="admin-alerta"><span class="admin-alerta-ponto"></span><div><strong><?= $totalPendentes ?> pedidos pendentes</strong><small>Pedidos que precisam de acompanhamento</small></div><a href="pedidos.php">Ver pedidos →</a></div>
        <div class="admin-alerta <?= $estoqueBaixo > 0 ? 'admin-alerta-aviso' : '' ?>"><span class="admin-alerta-ponto"></span><div><strong><?= $estoqueBaixo ?> produtos com estoque baixo</strong><small>Produtos com 5 unidades ou menos</small></div><a href="../catalogo.php">Ver catálogo →</a></div>
    </div>
    <div class="admin-conteudo-grid">
        <section class="admin-bloco">
            <div class="admin-bloco-topo"><div><span class="sobretitulo">ACOMPANHAMENTO</span><h2>Pedidos recentes</h2></div><a href="pedidos.php" class="link-ver">Ver todos →</a></div>
            <?php if ($ultimosPedidos): ?>
                <div class="admin-tabela-wrap"><table class="admin-tabela"><thead><tr><th>Pedido</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr></thead><tbody>
                <?php foreach ($ultimosPedidos as $pedido): ?><tr><td>#<?= (int) $pedido['id'] ?></td><td><?= htmlspecialchars($pedido['cliente_nome']) ?></td><td><?= date('d/m/Y', strtotime($pedido['data_pedido'])) ?></td><td><span class="admin-status admin-status-<?= htmlspecialchars($pedido['status']) ?>"><?= htmlspecialchars(statusAdmin($pedido['status'])) ?></span></td><td><?= precoAdmin($pedido['valor_total']) ?></td></tr><?php endforeach; ?>
                </tbody></table></div>
            <?php else: ?><div class="admin-vazio">Ainda não há pedidos registrados.</div><?php endif; ?>
        </section>
        <section class="admin-bloco">
            <div class="admin-bloco-topo"><div><span class="sobretitulo">INVENTÁRIO</span><h2>Atenção ao estoque</h2></div></div>
            <?php if ($produtosEstoque): ?><div class="admin-estoque-lista">
                <?php foreach ($produtosEstoque as $produto): ?><div class="admin-estoque-item"><span><?= htmlspecialchars($produto['nome']) ?></span><strong class="<?= (int) $produto['quantidade'] <= 5 ? 'estoque-alerta' : '' ?>"><?= (int) $produto['quantidade'] ?> un.</strong></div><?php endforeach; ?>
            </div><?php else: ?><div class="admin-vazio">Nenhum produto cadastrado.</div><?php endif; ?>
            <a href="../catalogo.php" class="btn btn-secundario admin-bloco-botao">Gerenciar produtos</a>
        </section>
    </div>
    <section class="admin-atalhos"><div><span class="sobretitulo">ATALHOS</span><h2>Gerencie sua loja</h2></div><a href="../catalogo.php" class="admin-atalho"><span>▦</span><strong>Produtos</strong><small>Consultar e editar catálogo</small><b>→</b></a><a href="../produto-novo.php" class="admin-atalho"><span>＋</span><strong>Novo produto</strong><small>Adicionar item ao catálogo</small><b>→</b></a><a href="pedidos.php" class="admin-atalho"><span>▤</span><strong>Pedidos</strong><small>Atualizar status das compras</small><b>→</b></a></section>
</main>
<footer><a href="../index.php" class="marca marca-footer"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a><p>Central de operações TechStore.</p><span class="copyright">TechStore © 2026 — Projeto acadêmico.</span></footer>
</body>
</html>
