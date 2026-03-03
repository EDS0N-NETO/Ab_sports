<?php
require_once 'includes/header.php';
requireLogin();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nome = trim($_POST['nome']);
    $apelido = trim($_POST['apelido']);
    $email = trim($_POST['email']);
    $nascimento = trim($_POST['nascimento']);

    
    if (empty($nome) || empty($apelido) || empty($email) || empty($nascimento)) {
        $error = "Todos os campos são obrigatórios";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email inválido";
    } else {
        try {
            
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Este email já está em uso por outro utilizador";
            } else {
                
                $stmt = $pdo->prepare("UPDATE users SET nome = ?, apelido = ?, email = ?, data_nascimento = ? WHERE id = ?");
                $stmt->execute([$nome, $apelido, $email, $nascimento, $_SESSION['user_id']]);
                $success = "Dados pessoais atualizados com sucesso";
            }
        } catch (PDOException $e) {
            $error = "Erro ao atualizar dados: " . $e->getMessage();
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    
    if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
        $error = "Todos os campos de password são obrigatórios";
    } elseif ($nova_senha !== $confirmar_senha) {
        $error = "As novas passwords não coincidem";
    } elseif (strlen($nova_senha) < 8) {
        $error = "A nova password deve ter pelo menos 8 caracteres";
    } else {
        try {
            
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($senha_atual, $user['password'])) {
                $error = "Password atual incorreta";
            } else {
                
                $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$nova_senha_hash, $_SESSION['user_id']]);
                $success = "Password alterada com sucesso";
            }
        } catch (PDOException $e) {
            $error = "Erro ao alterar password: " . $e->getMessage();
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_address'])) {
    $tipo_morada = trim($_POST['tipo_morada']);
    $nome = trim($_POST['nome']);
    $apelido = trim($_POST['apelido']);
    $endereco = trim($_POST['endereco']);
    $cep = trim($_POST['cep']);
    $cidade = trim($_POST['cidade']);
    $indicativo = trim($_POST['indicativo']);
    $numero_tel = trim($_POST['numero_tel']);
    $nif = trim($_POST['nif']);

    
    if (empty($nome) || empty($apelido) || empty($endereco) || empty($cep) || 
        empty($cidade) || empty($indicativo) || empty($numero_tel) || empty($nif)) {
        $error = "Todos os campos da morada são obrigatórios";
    } else {
        try {
            
            $stmt = $pdo->prepare("INSERT INTO addresses 
                (user_id, tipo_morada, nome, apelido, endereco, cep, cidade, indicativo, numero_tel, nif) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $_SESSION['user_id'],
                $tipo_morada,
                $nome,
                $apelido,
                $endereco,
                $cep,
                $cidade,
                $indicativo,
                $numero_tel,
                $nif
            ]);

            $success = "Morada adicionada com sucesso";
        } catch (PDOException $e) {
            $error = "Erro ao adicionar morada: " . $e->getMessage();
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_address'])) {
    $address_id = $_POST['address_id'];
    $tipo_morada = trim($_POST['tipo_morada']);
    $nome = trim($_POST['nome']);
    $apelido = trim($_POST['apelido']);
    $endereco = trim($_POST['endereco']);
    $cep = trim($_POST['cep']);
    $cidade = trim($_POST['cidade']);
    $indicativo = trim($_POST['indicativo']);
    $numero_tel = trim($_POST['numero_tel']);
    $nif = trim($_POST['nif']);

    
    if (empty($nome) || empty($apelido) || empty($endereco) || empty($cep) || 
        empty($cidade) || empty($indicativo) || empty($numero_tel) || empty($nif)) {
        $error = "Todos os campos da morada são obrigatórios";
    } else {
        try {
            
            $stmt = $pdo->prepare("SELECT id FROM addresses WHERE id = ? AND user_id = ?");
            $stmt->execute([$address_id, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() === 0) {
                $error = "Morada não encontrada";
            } else {
                
                $stmt = $pdo->prepare("UPDATE addresses SET 
                    tipo_morada = ?, 
                    nome = ?, 
                    apelido = ?, 
                    endereco = ?, 
                    cep = ?, 
                    cidade = ?, 
                    indicativo = ?, 
                    numero_tel = ?, 
                    nif = ? 
                    WHERE id = ? AND user_id = ?");
                
                $stmt->execute([
                    $tipo_morada,
                    $nome,
                    $apelido,
                    $endereco,
                    $cep,
                    $cidade,
                    $indicativo,
                    $numero_tel,
                    $nif,
                    $address_id,
                    $_SESSION['user_id']
                ]);

                $success = "Morada atualizada com sucesso";
            }
        } catch (PDOException $e) {
            $error = "Erro ao atualizar morada: " . $e->getMessage();
        }
    }
}


if (isset($_GET['delete_address'])) {
    $address_id = $_GET['delete_address'];

    try {
        
        $stmt = $pdo->prepare("SELECT id FROM addresses WHERE id = ? AND user_id = ?");
        $stmt->execute([$address_id, $_SESSION['user_id']]);
        
        if ($stmt->rowCount() === 0) {
            $error = "Morada não encontrada";
        } else {
            
            $stmt = $pdo->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
            $stmt->execute([$address_id, $_SESSION['user_id']]);
            $success = "Morada eliminada com sucesso";
        }
    } catch (PDOException $e) {
        $error = "Erro ao eliminar morada: " . $e->getMessage();
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();


$stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$addresses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil</title>
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
        color: #212529;
    }

    .main-container {
        display: flex;
        min-height: 100vh;
        padding: 2rem;
        gap: 2rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .sidebar {
        width: 260px;
        background-color: #ffffff;
        padding: 1.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .user-greeting p {
        font-size: 1.1rem;
        margin-bottom: 10px;
        color: #212529;
    }

    .user-greeting a {
        color: #6c757d;
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.2s;
    }

    .user-greeting a:hover {
        color: #0d6efd;
    }

    .sidebar-nav ul {
        list-style: none;
        padding: 0;
        margin: 2rem 0;
    }

    .sidebar-nav li {
        margin: 1rem 0;
    }

    .sidebar-nav a {
        color: #6c757d;
        text-decoration: none;
        display: block;
        padding: 8px 10px;
        border-left: 2px solid transparent;
        transition: all 0.2s;
        font-size: 1rem;
        border-radius: 4px;
    }

    .sidebar-nav li.active a,
    .sidebar-nav a:hover {
        color: #0d6efd;
        background-color: #f8f9fa;
        border-left: 2px solid #0d6efd;
    }

    .help-box {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 2rem;
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .help-box a {
        color: #0d6efd;
        text-decoration: underline;
    }

    .profile-content {
        flex: 1;
        padding: 2rem;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .profile-content h2,
    .profile-content h3 {
        border-left: 4px solid #0d6efd;
        padding-left: 1rem;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        font-weight: 600;
        color: #212529;
    }

    .form-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .form-row {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        flex: 1;
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #495057;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="date"],
    select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        background-color: #ffffff;
        color: #212529;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.2s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="date"]:focus,
    select:focus {
        border-color: #86b7fe;
        outline: none;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn {
        padding: 10px 16px;
        font-size: 1rem;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: #ffffff;
    }

    .btn-secondary:hover {
        background-color: #5c636a;
    }

    .btn-outline {
        border: 1px solid #0d6efd;
        color: #0d6efd;
        background: transparent;
    }

    .btn-outline:hover {
        background-color: #0d6efd;
        color: #ffffff;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        color: #ffffff;
    }

    .btn-danger:hover {
        background-color: #bb2d3b;
    }

    .info-text {
        font-size: 0.9rem;
        color: #6c757d;
        margin: 1rem 0;
    }

    .info-text a {
        color: #0d6efd;
        text-decoration: underline;
    }

    .address-card {
        border: 1px solid #dee2e6;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        background-color: #ffffff;
        position: relative;
    }

    .address-card h4 {
        margin-top: 0;
        color: #212529;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 0.5rem;
    }

    .address-actions {
        position: absolute;
        top: 1rem;
        right: 1rem;
        display: flex;
        gap: 0.5rem;
    }

    .address-form {
        display: none;
        margin-top: 1rem;
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
    }

    .alert-success {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    @media (max-width: 768px) {
        .main-container {
            flex-direction: column;
            padding: 1rem;
        }
        
        .sidebar {
            width: 100%;
        }
        
        .form-row {
            flex-direction: column;
            gap: 1rem;
        }
    }
    </style>
</head>
<body>
<div class="main-container">
    <aside class="sidebar">
        <div class="user-greeting">
            <p>Olá <strong><?= htmlspecialchars($user['nome']) ?></strong></p>
            <a href="logout.php">Terminar sessão</a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li class="active"><a href="#">Dados Pessoais</a></li>
                <li><a href="orders.php">As Minhas Encomendas/Faturas</a></li>
            </ul>
        </nav>
    </aside>

    <section class="profile-content">
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <h2>Dados Pessoais</h2>
        <form method="POST" action="" class="form-section">
            <input type="hidden" name="update_profile" value="1">
            <div class="form-row">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" placeholder="Nome" value="<?= htmlspecialchars($user['nome']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="apelido">Apelido</label>
                    <input type="text" id="apelido" name="apelido" placeholder="Apelido" value="<?= htmlspecialchars($user['apelido']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="nascimento">Data de Nascimento</label>
                    <input type="date" id="nascimento" name="nascimento" value="<?= htmlspecialchars($user['data_nascimento']) ?>" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">GUARDAR ALTERAÇÕES</button>
                <button type="reset" class="btn btn-secondary">RESTAURAR VALORES</button>
            </div>
        </form>

        <h3>Alterar Password</h3>
        <form method="POST" action="" class="form-section">
            <input type="hidden" name="update_password" value="1">
            <div class="form-group">
                <label for="senha_atual">Password Atual</label>
                <input type="password" id="senha_atual" name="senha_atual" placeholder="Password Atual" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nova_senha">Nova Password</label>
                    <input type="password" id="nova_senha" name="nova_senha" placeholder="Nova Password" required>
                </div>
                <div class="form-group">
                    <label for="confirmar_senha">Confirmar Nova Password</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirmar Nova Password" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">ALTERAR PASSWORD</button>
            </div>
        </form>

        
        <h3>Moradas de Entrega e de Faturação</h3>

        
        <?php if (count($addresses) > 0): ?>
            <?php foreach ($addresses as $addr): ?>
                <div class="address-card" id="address-<?= $addr['id'] ?>">
                    <div class="address-actions">
                        <button class="btn btn-outline edit-address-btn" data-id="<?= $addr['id'] ?>">Editar</button>
                        <a href="?delete_address=<?= $addr['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem a certeza que deseja eliminar esta morada?')">Eliminar</a>
                    </div>
                    <h4><?= htmlspecialchars($addr['tipo_morada'] === 'entrega' ? 'Morada de Entrega' : 'Morada de Faturação') ?></h4>
                    <p>
                        <strong><?= htmlspecialchars($addr['nome']) . ' ' . htmlspecialchars($addr['apelido']) ?></strong><br>
                        <?= htmlspecialchars($addr['endereco']) ?><br>
                        <?= htmlspecialchars($addr['cep']) ?>, <?= htmlspecialchars($addr['cidade']) ?><br>
                        <?= htmlspecialchars($addr['indicativo']) ?> <?= htmlspecialchars($addr['numero_tel']) ?><br>
                        NIF: <?= htmlspecialchars($addr['nif']) ?>
                    </p>
                    
                    
                    <div class="address-form" id="edit-form-<?= $addr['id'] ?>">
                        <form method="POST" action="">
                            <input type="hidden" name="update_address" value="1">
                            <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tipo de Morada</label>
                                    <select name="tipo_morada" required>
                                        <option value="entrega" <?= $addr['tipo_morada'] === 'entrega' ? 'selected' : '' ?>>Morada de Entrega</option>
                                        <option value="faturacao" <?= $addr['tipo_morada'] === 'faturacao' ? 'selected' : '' ?>>Morada de Faturação</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nome</label>
                                    <input type="text" name="nome" value="<?= htmlspecialchars($addr['nome']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Apelido</label>
                                    <input type="text" name="apelido" value="<?= htmlspecialchars($addr['apelido']) ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Morada</label>
                                    <input type="text" name="endereco" value="<?= htmlspecialchars($addr['endereco']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Código Postal</label>
                                    <input type="text" name="cep" value="<?= htmlspecialchars($addr['cep']) ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Cidade</label>
                                    <input type="text" name="cidade" value="<?= htmlspecialchars($addr['cidade']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Indicativo</label>
                                    <input type="text" name="indicativo" value="<?= htmlspecialchars($addr['indicativo']) ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Número de Telemóvel</label>
                                    <input type="text" name="numero_tel" value="<?= htmlspecialchars($addr['numero_tel']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>NIF</label>
                                    <input type="text" name="nif" value="<?= htmlspecialchars($addr['nif']) ?>" required>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Guardar Alterações</button>
                                <button type="button" class="btn btn-secondary cancel-edit-btn" data-id="<?= $addr['id'] ?>">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="info-text">Ainda não adicionou nenhuma morada.</div>
        <?php endif; ?>

        <button id="addAddressBtn" class="btn btn-outline">➕ Adicionar nova morada</button>

        
        <div id="addAddressForm" class="address-form">
            <h4>Adicionar Nova Morada</h4>
            <form method="POST" action="">
                <input type="hidden" name="add_address" value="1">
                <div class="form-row">
                    <div class="form-group">
                        <label>Tipo de Morada</label>
                        <select name="tipo_morada" required>
                            <option value="entrega">Morada de Entrega</option>
                            <option value="faturacao">Morada de Faturação</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nome</label>
                        <input type="text" name="nome" placeholder="Nome" required>
                    </div>
                    <div class="form-group">
                        <label>Apelido</label>
                        <input type="text" name="apelido" placeholder="Apelido" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Morada</label>
                        <input type="text" name="endereco" placeholder="Morada" required>
                    </div>
                    <div class="form-group">
                        <label>Código Postal</label>
                        <input type="text" name="cep" placeholder="Código Postal" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Cidade</label>
                        <input type="text" name="cidade" placeholder="Cidade" required>
                    </div>
                    <div class="form-group">
                        <label>Indicativo</label>
                        <input type="text" name="indicativo" placeholder="Indicativo" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Número de Telemóvel</label>
                        <input type="text" name="numero_tel" placeholder="Número de telemóvel" required>
                    </div>
                    <div class="form-group">
                        <label>NIF</label>
                        <input type="text" name="nif" placeholder="NIF" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Adicionar Morada</button>
                    <button type="button" class="btn btn-secondary" id="cancelAddAddressBtn">Cancelar</button>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const addAddressBtn = document.getElementById('addAddressBtn');
    const addAddressForm = document.getElementById('addAddressForm');
    const cancelAddAddressBtn = document.getElementById('cancelAddAddressBtn');
    
    addAddressBtn.addEventListener('click', function() {
        addAddressForm.style.display = 'block';
        addAddressBtn.style.display = 'none';
    });
    
    cancelAddAddressBtn.addEventListener('click', function() {
        addAddressForm.style.display = 'none';
        addAddressBtn.style.display = 'block';
    });
    
    
    document.querySelectorAll('.edit-address-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const addressId = this.getAttribute('data-id');
            const editForm = document.getElementById(`edit-form-${addressId}`);
            editForm.style.display = editForm.style.display === 'block' ? 'none' : 'block';
        });
    });
    
    document.querySelectorAll('.cancel-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const addressId = this.getAttribute('data-id');
            document.getElementById(`edit-form-${addressId}`).style.display = 'none';
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>