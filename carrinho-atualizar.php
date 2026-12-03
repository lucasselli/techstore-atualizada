
<?php
session_start();

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrinho.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$quantidade = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
    header('Location: carrinho.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT quantidade FROM produto WHERE id = ?"
);
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto || $quantidade > (int) $produto['quantidade']) {
    header('Location: carrinho.php');
    exit;
}

if (!isset($_SESSION['carrinho'][$id])) {
    header('Location: carrinho.php');
    exit;
}

$_SESSION['carrinho'][$id] = $quantidade;

header('Location: carrinho.php');
exit;
