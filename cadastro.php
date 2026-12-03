
<?php
require_once __DIR__ . '/includes/auth.php';

$retorno = $_GET['retorno'] ?? '';
if ($retorno !== '' && (!str_starts_with($retorno, '/') || str_starts_with($retorno, '//') || str_contains($retorno, '://'))) {
    $retorno = '';
}
if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=23">
    <style>
        .conta-container {
            max-width: 460px;
            margin: 70px auto;
            padding: 35px;
            background: #111a15;
            border: 1px solid #26372d;
            border-radius: 14px;
        }
        .conta-container h1 { margin-bottom: 10px; }
        .conta-container p { color: #aab7ae; margin-bottom: 25px; }
        .campo { margin-bottom: 18px; }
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
    <h1>Criar conta</h1>
    <p>Cadastre-se para aproveitar a TechStore.</p>

    <?php if (isset($_GET['erro'])): ?>
        <div class="mensagem"><?= htmlspecialchars($_GET['erro']) ?></div>
    <?php endif; ?>

    <form action="registrar.php" method="POST">
        <input type="hidden" name="retorno" value="<?= htmlspecialchars($retorno, ENT_QUOTES, 'UTF-8') ?>">
        <div class="campo">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" maxlength="120" required>
        </div>

        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="150" required>
        </div>

        <div class="campo">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" maxlength="20">
        </div>

        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" minlength="8" required>
        </div>

        <div class="campo">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="8" required>
        </div>

        <button type="submit">Criar minha conta</button>
    </form>

    <a href="login.php" class="conta-link">Já possui uma conta? Entrar</a>
</main>

</body>
</html>
