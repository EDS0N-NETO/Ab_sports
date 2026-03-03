<?php
require_once 'includes/header.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_atual = trim($_POST['senha_atual']);
    $nova_senha = trim($_POST['nova_senha']);
    $confirmar_senha = trim($_POST['confirmar_senha']);

    if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
        $_SESSION['error'] = 'Todos os campos são obrigatórios!';
        header('Location: profile.php');
        exit;
    }

    if ($nova_senha !== $confirmar_senha) {
        $_SESSION['error'] = 'As novas senhas não iguais!';
        header('Location: profile.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($senha_atual, $user['password'])) {
        $_SESSION['error'] = 'Senha atual incorreta!';
        header('Location: profile.php');
        exit;
    }

    $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$nova_senha_hash, $_SESSION['user_id']]);

    $_SESSION['success'] = 'Palavra-pass alterada com sucesso!';
    header('Location: profile.php');
    exit;
}
?>
