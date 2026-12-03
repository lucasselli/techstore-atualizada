
<?php
require_once __DIR__ . '/includes/auth.php';

require_once 'conexao.php';
require_once 'dao/UsuarioDAO.php';
require_once 'dao/ClienteDAO.php';

function voltarComErro($mensagem)
{
    header('Location: cadastro.php?erro=' . urlencode($mensagem));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

if ($nome === '' || strlen($nome) > 120) {
    voltarComErro('Informe um nome válido.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    voltarComErro('Informe um e-mail válido.');
}

if (strlen($telefone) > 20) {
    voltarComErro('O telefone deve ter até 20 caracteres.');
}

if (strlen($senha) < 8) {
    voltarComErro('A senha precisa ter pelo menos 8 caracteres.');
}

if ($senha !== $confirmarSenha) {
    voltarComErro('As senhas não coincidem.');
}

$usuarioDAO = new UsuarioDAO($pdo);
$clienteDAO = new ClienteDAO($pdo);

if ($usuarioDAO->buscarPorEmail($email)) {
    voltarComErro('Este e-mail já está cadastrado.');
}

try {
    $pdo->beginTransaction();

    $usuarioDAO->inserir($nome, $email, $senha, 'cliente');

    $usuario = $usuarioDAO->buscarPorEmail($email);

    if (!$usuario) {
        throw new Exception('Não foi possível recuperar o usuário cadastrado.');
    }

    $clienteDAO->inserir(
        $usuario['id'],
        $telefone !== '' ? $telefone : null
    );

    $pdo->commit();

    $retorno = $_POST['retorno'] ?? '';
    if ($retorno !== '' && (!str_starts_with($retorno, '/') || str_starts_with($retorno, '//') || str_contains($retorno, '://'))) {
        $retorno = '';
    }
    header('Location: login.php?cadastro=sucesso&retorno=' . urlencode($retorno));
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    voltarComErro('Não foi possível concluir o cadastro. Tente novamente.');
}
