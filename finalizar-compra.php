
<?php
session_start();

require_once 'conexao.php';
require_once 'dao/ClienteDAO.php';
require_once 'dao/PedidoDAO.php';
require_once 'dao/ItemPedidoDAO.php';

function voltarCarrinho($mensagem)
{
    $_SESSION['mensagem_carrinho'] = $mensagem;
    header('Location: carrinho.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrinho.php');
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php?erro=' . urlencode('Entre na sua conta para finalizar a compra.'));
    exit;
}

if (($_SESSION['usuario_tipo'] ?? '') !== 'cliente') {
    voltarCarrinho('Somente clientes podem realizar compras.');
}

$carrinho = $_SESSION['carrinho'] ?? [];

if (empty($carrinho)) {
    voltarCarrinho('Seu carrinho está vazio.');
}

try {
    $clienteDAO = new ClienteDAO($pdo);
    $pedidoDAO = new PedidoDAO($pdo);
    $itemPedidoDAO = new ItemPedidoDAO($pdo);

    $cliente = $clienteDAO->buscarPorUsuarioId($_SESSION['usuario_id']);

    if (!$cliente) {
        voltarCarrinho('Não foi encontrado um cadastro de cliente para sua conta.');
    }

    $itens = [];

    foreach ($carrinho as $id => $quantidade) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantidade = filter_var($quantidade, FILTER_VALIDATE_INT);

        if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
            voltarCarrinho('Existe um produto ou quantidade inválida no carrinho.');
        }

        $itens[$id] = $quantidade;
    }

    $ids = array_keys($itens);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id, nome, preco, quantidade
         FROM produto
         WHERE id IN ($marcadores)
         FOR UPDATE"
    );

    $stmt->execute($ids);
    $produtos = $stmt->fetchAll();

    if (count($produtos) !== count($itens)) {
        throw new Exception('Um ou mais produtos não estão mais disponíveis.');
    }

    $total = 0;

    foreach ($produtos as $produto) {
        $id = (int) $produto['id'];
        $quantidade = $itens[$id];

        if ($quantidade > (int) $produto['quantidade']) {
            throw new Exception(
                'Estoque insuficiente para o produto: ' . $produto['nome']
            );
        }

        $total += (float) $produto['preco'] * $quantidade;
    }

    $total = round($total, 2);

    $pedidoDAO->inserir(
        (int) $cliente['id'],
        $total,
        'pendente'
    );

    $pedidoId = (int) $pdo->lastInsertId();

    foreach ($produtos as $produto) {
        $id = (int) $produto['id'];
        $quantidade = $itens[$id];
        $preco = (float) $produto['preco'];

        $itemPedidoDAO->inserir(
            $pedidoId,
            $id,
            $quantidade,
            $preco
        );

        $stmtEstoque = $pdo->prepare(
            "UPDATE produto
             SET quantidade = quantidade - ?
             WHERE id = ? AND quantidade >= ?"
        );

        $stmtEstoque->execute([
            $quantidade,
            $id,
            $quantidade
        ]);

        if ($stmtEstoque->rowCount() !== 1) {
            throw new Exception(
                'Não foi possível atualizar o estoque de ' . $produto['nome'] . '.'
            );
        }
    }

    $pdo->commit();

    unset($_SESSION['carrinho']);

    header('Location: pedido-confirmado.php?id=' . $pedidoId);
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    voltarCarrinho(
        $e instanceof Exception
            ? $e->getMessage()
            : 'Não foi possível finalizar a compra. Tente novamente.'
    );
}
