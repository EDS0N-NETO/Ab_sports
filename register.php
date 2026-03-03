<?php
require_once 'includes/header.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = sanitizeInput($_POST['nome']);
    $apelido = sanitizeInput($_POST['apelido']);
    $telefone = sanitizeInput($_POST['telefone']);
    $email = sanitizeInput($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $data_nascimento = $_POST['data_nascimento'];
    $nif = !empty($_POST['nif']) ? sanitizeInput($_POST['nif']) : null;

    $stmt = $pdo->prepare("INSERT INTO users (nome, apelido, telefone, email, password, data_nascimento, nif) VALUES (?, ?, ?, ?, ?, ?, ?)");

    try {
        $stmt->execute([$nome, $apelido, $telefone, $email, $password, $data_nascimento, $nif]);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        redirect('index.php');
    } catch (PDOException $e) {
        $error = "Erro ao registar: este email já existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Registar - AB SPORTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
   
    :root {
        --primary: #000000; 
        --dark: #ffffff;    
        --light: #999999;   
        --gray: #f2f2f2;    
        --black: #000000;
    }

    
    body {
        background-color: var(--dark);  
        color: var(--black);             
    }

    
    .register-form {
        max-width: 400px;
        margin: 0 auto;
        padding: 2rem;
        background-color: var(--gray);  
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .register-form h2 {
        text-align: center;
        margin-bottom: 1rem;
        color: var(--black);
    }

    .register-form img.logo {
        display: block;
        width: 48px;
        height: 48px;
        margin-bottom: 1rem;
        margin-left: auto;
        margin-right: auto;
    }

    .register-form input {
        margin-bottom: 1rem;
    }

    .register-form .btn-success {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .register-form .btn-success:hover {
        background-color: #333333;
        border-color: #333333;
    }

    .register-form .alert {
        margin-bottom: 1rem;
    }

    .register-form label {
        color: var(--black);
    }

    .register-form .form-control {
        background-color: #ffffff;
        border: 1px solid var(--light);
        color: var(--black);
    }

    .register-form .form-control:focus {
        border-color: var(--primary);
    }

    .register-form .form-control::placeholder {
        color: var(--light);
    }

    .register-form .form-control:focus::placeholder {
        color: var(--black);
    }
</style>

</head>
<body>

<div class="container py-5">
    <div class="register-form">
        <img src="assets/images/logo.png" alt="AB SPORTS" class="logo" width="48" height="48">
        <h2>Registar</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="nome">Introduz o teu nome completo.</label>
            <input type="text" name="nome" class="form-control" placeholder="Nome" required>
            <input type="text" name="apelido" class="form-control" placeholder="Apelido" required>
            <input type="tel" name="telefone" class="form-control" placeholder="Telemóvel" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Senha" required>
            <input type="date" name="data_nascimento" class="form-control" required>
            <input type="text" name="nif" class="form-control" placeholder="NIF (opcional)">
            <button type="submit" class="btn btn-success w-100">Criar Conta</button>
        </form>
    </div>
</div>

</body>
</html>
