<?php

header('Content-Type: application/json; charset=utf-8');

function responder($codigo, $dados)
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['usuario_id']) || ($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
    responder(403, ['erro' => 'Somente administradores podem cadastrar, editar ou excluir produtos.']);
}

require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../dao/ProdutoDAO.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$entrada = json_decode(file_get_contents('php://input'), true);

if (!in_array($metodo, ['POST', 'PUT', 'DELETE'], true)) {
    header('Allow: POST, PUT, DELETE');
    responder(405, ['erro' => 'Método não permitido.']);
}

if (!is_array($entrada)) {
    responder(400, ['erro' => 'Envie um JSON válido.']);
}

$produtoDAO = new ProdutoDAO($pdo);

function validarProdutoAcao($dados)
{
    if (
        empty($dados['categoria_id']) ||
        !filter_var($dados['categoria_id'], FILTER_VALIDATE_INT) ||
        (int) $dados['categoria_id'] < 1 ||
        !isset($dados['nome']) ||
        trim((string) $dados['nome']) === '' ||
        !isset($dados['preco']) ||
        !is_numeric($dados['preco']) ||
        (float) $dados['preco'] < 0 ||
        !isset($dados['quantidade']) ||
        filter_var($dados['quantidade'], FILTER_VALIDATE_INT) === false ||
        (int) $dados['quantidade'] < 0
    ) {
        responder(400, ['erro' => 'Informe categoria, nome, preço e quantidade válidos.']);
    }

    if (strlen(trim((string) $dados['nome'])) > 120) {
        responder(400, ['erro' => 'O nome deve ter até 120 caracteres.']);
    }

    if (isset($dados['descricao']) && strlen((string) $dados['descricao']) > 255) {
        responder(400, ['erro' => 'A descrição deve ter até 255 caracteres.']);
    }

    if (isset($dados['imagem']) && strlen((string) $dados['imagem']) > 255) {
        responder(400, ['erro' => 'O campo imagem deve ter até 255 caracteres.']);
    }
}

try {
    if ($metodo === 'DELETE') {
        $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            responder(400, ['erro' => 'ID inválido.']);
        }

        if (!$produtoDAO->buscarPorId($id)) {
            responder(404, ['erro' => 'Produto não encontrado.']);
        }

        if (!$produtoDAO->excluir($id)) {
            responder(409, ['erro' => 'O produto não foi excluído. Atualize a página e tente novamente.']);
        }

        responder(200, ['mensagem' => 'Produto excluído com sucesso.']);
    }

    $dados = $entrada['produto'] ?? null;

    if (!is_array($dados)) {
        responder(400, ['erro' => 'Dados do produto não informados.']);
    }

    validarProdutoAcao($dados);

    $stmt = $pdo->prepare('SELECT id FROM categoria WHERE id = ?');
    $stmt->execute([(int) $dados['categoria_id']]);

    if (!$stmt->fetch()) {
        responder(400, ['erro' => 'A categoria informada não existe.']);
    }

    $nome = trim((string) $dados['nome']);
    $descricao = $dados['descricao'] ?? null;
    $imagem = $dados['imagem'] ?? null;
    $preco = (float) $dados['preco'];
    $quantidade = (int) $dados['quantidade'];
    $ativo = isset($dados['ativo']) ? (int) (bool) $dados['ativo'] : 1;

    if ($metodo === 'POST') {
        $produtoDAO->inserir(
            (int) $dados['categoria_id'],
            $nome,
            $descricao,
            $preco,
            $quantidade,
            $imagem,
            $ativo
        );

        responder(201, ['mensagem' => 'Produto cadastrado com sucesso.']);
    }

    $id = filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        responder(400, ['erro' => 'ID inválido.']);
    }

    if (!$produtoDAO->buscarPorId($id)) {
        responder(404, ['erro' => 'Produto não encontrado.']);
    }

    $produtoDAO->atualizar(
        $id,
        (int) $dados['categoria_id'],
        $nome,
        $descricao,
        $preco,
        $quantidade,
        $imagem,
        $ativo
    );

    responder(200, ['mensagem' => 'Produto atualizado com sucesso.']);

} catch (PDOException $e) {
    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        responder(409, ['erro' => 'Este produto está vinculado a um ou mais pedidos e não pode ser excluído.']);
    }

    responder(500, ['erro' => 'Não foi possível concluir a operação no banco de dados.']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    responder(500, ['erro' => 'Ocorreu um erro interno ao processar o produto.']);
}
