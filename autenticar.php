
<?php
require_once __DIR__ . '/includes/auth.php';

require_once 'conexao.php';
require_once 'dao/UsuarioDAO.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

$usuarioDAO = new UsuarioDAO($pdo);
$usuario = $usuarioDAO->buscarPorEmail($email);

if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
    header('Location: login.php?erro=' . urlencode('E-mail ou senha incorretos.'));
    exit;
}

if (!in_array($usuario['tipo'], ['cliente', 'admin'], true)) {
    header('Location: login.php?erro=' . urlencode('Tipo de usuário inválido.'));
    exit;
}

session_regenerate_id(true);

$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];
$_SESSION['usuario_email'] = $usuario['email'];
$_SESSION['usuario_tipo'] = $usuario['tipo'];

if ($usuario['tipo'] === 'admin') {
    header('Location: admin/index.php');
    exit;
}

header('Location: index.php');
exit;
