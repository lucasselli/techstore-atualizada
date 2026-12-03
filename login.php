
<?php
require_once __DIR__ . '/includes/auth.php';

$retorno = $_GET['retorno'] ?? '';
if ($retorno !== '' && (!str_starts_with($retorno, '/') || str_starts_with($retorno, '//') || str_contains($retorno, '://'))) {
    $retorno = '';
}
if (isset($_SESSION['usuario_id'])) {
    if (($_SESSION['usuario_tipo'] ?? '') === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: ' . ($retorno !== '' ? $retorno : 'minha-conta.php'));
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha conta | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">
    <style>
        .conta-container {
            max-width: 430px;
            margin: 80px auto;
            padding: 35px;
            background: #111a15;
            border: 1px solid #26372d;
            border-radius: 14px;
        }
        .conta-container h1 { margin-bottom: 10px; }
        .conta-container p { color: #aab7ae; margin-bottom: 25px; }
        .campo { margin-bottom: 20px; }
        .campo label { display: block; margin-bottom: 8px; }
        .campo input {
            width: 100%;
            padding: 13px;
            border: 1px solid #34483b;
            border-radius: 7px;
            background: #0b0f0d;
            color: white;
            box-sizing: border-box;
        }
        .conta-container button {
            width: 100%;
            padding: 14px;
            background: #36e58c;
            color: #07120b;
            border: 0;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }
        .conta-link { display: block; margin-top: 20px; color: #36e58c; }
        .mensagem { color: #36e58c; margin-bottom: 15px; }
        .erro { color: #ff7777; }
    </style>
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

<main class="conta-container">
    <h1>Bem-vindo de volta!</h1>
    <p>Entre na sua conta TechStore.</p>

    <?php if (isset($_GET['cadastro'])): ?>
        <div class="mensagem">Cadastro realizado! Faça seu login.</div>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <div class="erro"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>

    <form action="autenticar.php" method="POST">
        <input type="hidden" name="retorno" value="<?= htmlspecialchars($retorno, ENT_QUOTES, 'UTF-8') ?>">
        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <button type="submit">Entrar</button>
    </form>

    <a href="cadastro.php?retorno=<?= urlencode($retorno) ?>" class="conta-link">Ainda não tem conta? Cadastre-se</a>
</main>

</body>
</html>
