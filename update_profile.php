<?php
require_once 'includes/header.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $apelido = trim($_POST['apelido']);
    $telefone = trim($_POST['telefone']);
    $email = trim($_POST['email']);
    $nascimento = $_POST['nascimento'];

    if (empty($nome) || empty($apelido) || empty($telefone) || empty($email) || empty($nascimento)) {
        $_SESSION['error'] = 'Todos os campos são obrigatórios!';
        header('Location: profile.php');
        exit;
    }

    $stmt = $pdo->prepare("UPDATE users SET nome = ?, apelido = ?, telefone = ?, email = ?, nascimento = ? WHERE id = ?");
    $stmt->execute([$nome, $apelido, $telefone, $email, $nascimento, $_SESSION['user_id']]);

    $_SESSION['success'] = 'Informações atualizadas com sucesso!';
    header('Location: profile.php');
    exit;
}
?>
