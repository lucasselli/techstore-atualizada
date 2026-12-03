
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once 'conexao.php';

function responder($codigo, $dados)
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    responder(401, [
        'erro' => 'Entre ou crie uma conta para adicionar produtos ao carrinho.',
        'redirecionar' => 'login.php'
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responder(405, ['erro' => 'Método não permitido.']);
}

$entrada = json_decode(file_get_contents('php://input'), true);

$id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT);
$quantidade = filter_var($entrada['quantidade'] ?? 1, FILTER_VALIDATE_INT);

if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
    responder(400, ['erro' => 'Produto ou quantidade inválida.']);
}

$stmt = $pdo->prepare(
    "SELECT id, nome, quantidade FROM produto WHERE id = ?"
);
$stmt->execute([$id]);

$produto = $stmt->fetch();

if (!$produto) {
    responder(404, ['erro' => 'Produto não encontrado.']);
}

if ($quantidade > (int) $produto['quantidade']) {
    responder(409, ['erro' => 'Quantidade maior que o estoque disponível.']);
}

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$quantidadeAtual = (int) ($_SESSION['carrinho'][$id] ?? 0);
$novaQuantidade = $quantidadeAtual + $quantidade;

if ($novaQuantidade > (int) $produto['quantidade']) {
    responder(409, [
        'erro' => 'Não há estoque suficiente para adicionar essa quantidade.'
    ]);
}

$_SESSION['carrinho'][$id] = $novaQuantidade;

responder(200, [
    'mensagem' => $produto['nome'] . ' adicionado ao carrinho!',
    'quantidade_itens' => array_sum($_SESSION['carrinho'])
]);
