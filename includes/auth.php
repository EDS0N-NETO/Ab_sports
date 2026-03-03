<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Impede acesso sem login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['login_required'] = "Precisas de estar logado para aceder a esta página.";
        header("Location: /login.php");
        exit;
    }
}

// Impede acesso a não-admins
function requireAdmin() {
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        header("HTTP/1.1 403 Forbidden");
        echo "Acesso negado.";
        exit;
    }
}
?>
