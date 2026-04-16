<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

// Verifica se o usuário é administrador
function isAdmin() {
    return (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1);
}

// Redireciona para o login se não estiver logado
function exigeLogin() {
    if (!estaLogado()) {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $prefix = strpos($script, '/admin/') !== false ? '../' : '';
        header("Location: {$prefix}login.php");
        exit();
    }
}

// Redireciona para a home se não for admin
function exigeAdmin() {
    if (!isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

// Formatação de data brasileira
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

// Formatação de preço em Real
function formatarPreco($preco) {
    return 'R$ ' . number_format($preco, 2, ',', '.');
}
?>
