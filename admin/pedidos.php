
<?php
session_start();

require_once '../conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}

if (empty($_SESSION['csrf_pedidos'])) {
    $_SESSION['csrf_pedidos'] = bin2hex(random_bytes(32));
}

$mensagem = $_SESSION['mensagem_pedidos'] ?? '';
unset($_SESSION['mensagem_pedidos']);

$statusPermitidos = [
    'pendente',
    'em_processamento',
    'concluido',
    'cancelado'
];

function normalizarStatus($status)
{
    return strtolower(str_replace(' ', '_', trim((string) $status)));
}

function nomeStatus($status)
{
    $status = normalizarStatus($status);

    $nomes = [
        'pendente' => 'Pendente',
        'em_processamento' => 'Em processamento',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado'
    ];

    return $nomes[$status] ?? ucfirst($status);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $pedidoId = filter_var($_POST['pedido_id'] ?? null, FILTER_VALIDATE_INT);
    $acao = $_POST['acao'] ?? '';

    if (!hash_equals($_SESSION['csrf_pedidos'], $token)) {
        $_SESSION['mensagem_pedidos'] = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif (!$pedidoId) {
        $_SESSION['mensagem_pedidos'] = 'Pedido inválido.';
    } elseif ($acao === 'excluir') {
        try {
            $pdo->beginTransaction();
            $verificar = $pdo->prepare("SELECT id FROM pedido WHERE id = ? FOR UPDATE");
            $verificar->execute([$pedidoId]);

            if (!$verificar->fetchColumn()) {
                $pdo->rollBack();
                $_SESSION['mensagem_pedidos'] = 'Pedido não encontrado.';
            } else {
                $itens = $pdo->prepare("DELETE FROM item_pedido WHERE pedido_id = ?");
                $itens->execute([$pedidoId]);
                $excluir = $pdo->prepare("DELETE FROM pedido WHERE id = ?");
                $excluir->execute([$pedidoId]);
                $pdo->commit();
                $_SESSION['mensagem_pedidos'] = 'Pedido #' . $pedidoId . ' excluído com sucesso.';
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($e->getMessage());
            $_SESSION['mensagem_pedidos'] = 'Não foi possível excluir o pedido.';
        }
    } elseif ($acao === 'atualizar') {
        $novoStatus = normalizarStatus($_POST['status'] ?? '');

        if (!in_array($novoStatus, $statusPermitidos, true)) {
            $_SESSION['mensagem_pedidos'] = 'Status inválido para atualizar o pedido.';
        } else {
            $stmt = $pdo->prepare("UPDATE pedido SET status = ? WHERE id = ?");
            $stmt->execute([$novoStatus, $pedidoId]);
            $verificar = $pdo->prepare("SELECT status FROM pedido WHERE id = ?");
            $verificar->execute([$pedidoId]);
            $statusAtual = $verificar->fetchColumn();

            if ($statusAtual === false) {
                $_SESSION['mensagem_pedidos'] = 'Pedido não encontrado.';
            } elseif (normalizarStatus($statusAtual) === $novoStatus) {
                $_SESSION['mensagem_pedidos'] = 'Status do pedido atualizado com sucesso!';
            } else {
                $_SESSION['mensagem_pedidos'] = 'Não foi possível atualizar o pedido.';
            }
        }
    } else {
        $_SESSION['mensagem_pedidos'] = 'Ação inválida.';
    }

    header('Location: pedidos.php');
    exit;
}

$stmt = $pdo->query(
    "SELECT
        pedido.id,
        pedido.data_pedido,
        pedido.valor_total,
        pedido.status,
        usuario.nome AS cliente_nome,
        usuario.email AS cliente_email
     FROM pedido
     INNER JOIN cliente ON cliente.id = pedido.cliente_id
     INNER JOIN usuario ON usuario.id = cliente.usuario_id
     ORDER BY pedido.data_pedido DESC, pedido.id DESC"
);

$pedidos = $stmt->fetchAll();

function formatarPrecoPedido($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar pedidos | TechStore</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=23">

    <style>
        .pedidos-admin {
            max-width: 1100px;
            margin: 50px auto;
        }

        .pedido-admin-card {
            background: #111a15;
            border: 1px solid #26372d;
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
        }

        .pedido-admin-topo {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .pedido-admin-itens {
            border-top: 1px solid #26372d;
            padding-top: 15px;
        }

        .pedido-admin-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
        }

        .pedido-admin-total {
            text-align: right;
            font-size: 20px;
            margin-top: 20px;
        }

        .pedido-admin-status {
            color: #36e58c;
            font-weight: bold;
            display: inline-block;
            min-height: 20px;
        }

        .form-status {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .form-status select {
            padding: 10px;
            background: #0b0f0d;
            color: white;
            border: 1px solid #34483b;
            border-radius: 7px;
        }

        .btn-perigo {
            background: #351515;
            color: #ff7777;
            border: 1px solid #a83232;
        }

        .btn-perigo:hover {
            background: #501b1b;
            color: #ffffff;
        }

        .mensagem-admin {
            padding: 14px;
            margin: 20px 0;
            background: #172b20;
            border: 1px solid #36e58c;
            border-radius: 8px;
        }

        .sem-pedidos {
            padding: 35px;
            margin-top: 25px;
            background: #111a15;
            border-radius: 12px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .pedido-admin-item {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="../index.php" class="marca"><span class="logo-simbolo"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 3L43 14V34L24 45L5 34V14L24 3Z" stroke="currentColor" stroke-width="3"/><path d="M29 12L17 25H25L19 36L32 21H24L29 12Z" fill="currentColor"/></svg></span><span class="logo-texto">Tech<span>Store</span><small>.</small></span></a>

    <nav>
        <a href="index.php">Painel</a>
        <a href="pedidos.php" class="ativo">Pedidos</a>
        <a href="../index.php">Loja</a>
        <a href="../logout.php">Sair</a>
    <span class="admin-usuario-logado">⚡ <?= htmlspecialchars($_SESSION["usuario_nome"] ?? "Admin") ?> <small>ADMIN</small></span>
    </nav>
</header>

<main class="container secao pedidos-admin">
    <span class="sobretitulo">ADMINISTRAÇÃO</span>
    <h1>Gerenciar pedidos</h1>
    <p class="subtitulo">Consulte as compras e atualize seus status.</p>

    <?php if ($mensagem): ?>
        <p class="mensagem-admin" role="alert">
            <?= htmlspecialchars($mensagem) ?>
        </p>
    <?php endif; ?>

    <?php if (empty($pedidos)): ?>
        <div class="sem-pedidos">
            <h2>Nenhum pedido encontrado.</h2>
            <p>Quando os clientes realizarem compras, elas aparecerão aqui.</p>
        </div>
    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>
            <?php
            $stmtItens = $pdo->prepare(
                "SELECT
                    item_pedido.quantidade,
                    item_pedido.preco_unitario,
                    produto.nome AS produto_nome
                 FROM item_pedido
                 INNER JOIN produto ON produto.id = item_pedido.produto_id
                 WHERE item_pedido.pedido_id = ?"
            );

            $stmtItens->execute([$pedido['id']]);
            $itens = $stmtItens->fetchAll();

            $statusAtual = normalizarStatus($pedido['status']);
            ?>

            <div class="pedido-admin-card">
                <div class="pedido-admin-topo">
                    <div>
                        <h2>Pedido #<?= (int) $pedido['id'] ?></h2>
                        <p>
                            Data:
                            <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?>
                        </p>
                    </div>

                    <div>
                        <p>Cliente:</p>
                        <strong><?= htmlspecialchars($pedido['cliente_nome']) ?></strong>
                        <p><?= htmlspecialchars($pedido['cliente_email']) ?></p>
                    </div>

                    <div>
                        <p>Status atual:</p>
                        <span class="pedido-admin-status">
                            <?= htmlspecialchars(nomeStatus($pedido['status'])) ?>
                        </span>
                    </div>
                </div>

                <div class="pedido-admin-itens">
                    <h3>Produtos comprados</h3>

                    <?php foreach ($itens as $item): ?>
                        <div class="pedido-admin-item">
                            <span>
                                <?= htmlspecialchars($item['produto_nome']) ?>
                                (<?= (int) $item['quantidade'] ?>x)
                            </span>

                            <strong>
                                <?= formatarPrecoPedido(
                                    $item['preco_unitario'] * $item['quantidade']
                                ) ?>
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pedido-admin-total">
                    Total:
                    <strong><?= formatarPrecoPedido($pedido['valor_total']) ?></strong>
                </div>

                <form method="POST" class="form-status">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_pedidos']) ?>"
                    >

                    <input
                        type="hidden"
                        name="pedido_id"
                        value="<?= (int) $pedido['id'] ?>"
                    >

                    <label for="status-<?= (int) $pedido['id'] ?>">
                        Alterar status:
                    </label>

                    <select
                        name="status"
                        id="status-<?= (int) $pedido['id'] ?>"
                        required
                    >
                        <?php foreach ($statusPermitidos as $status): ?>
                            <option
                                value="<?= htmlspecialchars($status) ?>"
                                <?= $statusAtual === $status ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars(nomeStatus($status)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" name="acao" value="atualizar" class="btn">
                        Atualizar pedido
                    </button>
                    <button
                        type="submit"
                        name="acao"
                        value="excluir"
                        class="btn btn-perigo"
                        formnovalidate
                        onclick="return confirm('Tem certeza que deseja excluir permanentemente o pedido #<?= (int) $pedido['id'] ?>?');"
                    >
                        Excluir pedido
                    </button>
                </form>
            </div>
        <?php endforeach; ?>

    <?php endif; ?>

    <p style="margin-top: 25px;">
        <a href="index.php" class="btn btn-secundario">
            Voltar ao painel
        </a>
    </p>
</main>

</body>
</html>
