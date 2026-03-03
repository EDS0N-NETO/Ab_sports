<?php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['is_admin'] = (bool)$user['is_admin'];
        redirect('index.php');
    } else {
        $error = "Email ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Entrar - AB_SPORTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    :root {
        --bg-page: #ffffff;
        --text: #000000;
        --bg-form: #ffffff;
        --border: #000000;
        --input-bg: #ffffff;
        --input-text: #000000;
        --placeholder: #555555;
        --btn-bg: #000000;
        --btn-text: #ffffff;
    }

    body {
        background-color: var(--bg-page);
        color: var(--text);
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 0;
    }

    .login-form {
        max-width: 400px;
        margin: 2rem auto;
        padding: 2rem;
        background-color: var(--bg-form);
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: none;
    }

    .login-form h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: var(--text);
    }

    .login-form img.logo {
        display: block;
        margin: 0 auto 1rem;
    }

    .login-form label {
        color: var(--text);
        font-weight: 500;
    }

    .login-form .form-control {
        background-color: var(--input-bg);
        color: var(--input-text);
        border: 1px solid var(--border);
        border-radius: 4px;
        padding: 0.5rem;
        margin-bottom: 1rem;
    }

    .login-form .form-control::placeholder {
        color: var(--placeholder);
    }

    .login-form .form-control:focus {
        outline: none;
        border-color: var(--border);
        box-shadow: 0 0 0 2px rgba(0,0,0,0.1);
    }

    .login-form .btn-primary {
        width: 100%;
        background-color: var(--btn-bg);
        border: 1px solid var(--btn-bg);
        color: var(--btn-text);
        font-weight: 600;
        border-radius: 4px;
        padding: 0.5rem;
        transition: background-color 0.2s;
    }

    .login-form .btn-primary:hover {
        background-color: #333333;
        border-color: #333333;
    }

    .login-form .alert {
        background-color: var(--bg-form);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 4px;
        padding: 0.5rem;
        margin-bottom: 1rem;
    }

    .forgot-link {
        display: inline-block;
        margin-top: 0.75rem;
        color: #000;
        font-size: 0.9rem;
        text-decoration: underline;
        transition: color 0.2s;
    }

    .forgot-link:hover {
        color: #555;
    }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="login-form">
        <img src="assets/images/logo.png" alt="AB SPORTS" class="logo" width="48" height="48">
        <h2>Entrar</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="email">Introduz o teu endereço de e-mail para te juntares a nós </label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>

            <label for="password">Palavra passe</label>
            <input type="password" name="password" class="form-control" placeholder="Palavra passe" required>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>

            <div class="text-center">
                <a href="recuperar_password.php" class="forgot-link">Esqueceste a palavra-passe?</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
