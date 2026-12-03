<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function usuarioEhAdmin()
{
    return !empty($_SESSION['usuario_id']) && (($_SESSION['usuario_tipo'] ?? '') === 'admin');
}

function exigirAdministrador($destino = 'index.php')
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php?erro=' . urlencode('Entre na sua conta para continuar.'));
        exit;
    }

    if (!usuarioEhAdmin()) {
        header('Location: ' . $destino . '?erro=' . urlencode('Acesso restrito ao administrador.'));
        exit;
    }
}

function menuUsuarioTechStore()
{
    if (empty($_SESSION['usuario_id'])) {
        return '<a class="usuario-menu usuario-visitante" href="login.php"><span class="usuario-icone">♙</span><span>Entrar</span></a>';
    }

    $nome = htmlspecialchars((string) ($_SESSION['usuario_nome'] ?? 'Minha conta'), ENT_QUOTES, 'UTF-8');
    if (usuarioEhAdmin()) {
        return '<a class="usuario-menu usuario-admin" href="admin/index.php"><span class="usuario-icone">⚡</span><span>' . $nome . '</span><small>ADMIN</small></a>';
    }

    return '<a class="usuario-menu" href="minha-conta.php"><span class="usuario-icone">♙</span><span>' . $nome . '</span></a>';
}
