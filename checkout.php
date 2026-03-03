<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Você precisa estar logado para realizar uma compra!';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];


$stmt = $pdo->prepare("
    SELECT c.id AS cart_id, p.id AS product_id, p.nome AS produto_nome, p.preco, c.quantidade, c.size
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    $_SESSION['error'] = 'Seu carrinho está vazio!';
    header('Location: cart.php');
    exit;
}


$stmt = $pdo->prepare("SELECT nome, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$recipient_name = $user ? $user['nome'] : 'Usuário Anônimo';
$user_email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $total = 0;
    $items = [];

    foreach ($cart_items as $item) {
        $subtotal = $item['preco'] * $item['quantidade'];
        $total += $subtotal;
        $items[] = [
            'product_id' => $item['product_id'],
            'nome' => $item['produto_nome'],
            'quantidade' => $item['quantidade'],
            'preco' => $item['preco']
        ];
    }

    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $delivery_method = $_POST['delivery_method'];
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, estado, recipient_name, address, phone, delivery_method, notes)
                           VALUES (?, ?, 'pendente', ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $total, $recipient_name, $address, $phone, $delivery_method, $notes]);

    $order_id = $pdo->lastInsertId();

    
    foreach ($items as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, produto_nome, quantidade, preco_unitario)
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['nome'], $item['quantidade'], $item['preco']]);
    }

    $stmt = $pdo->prepare("INSERT INTO payments (order_id, status, payment_method, amount)
                           VALUES (?, 'pendente', 'iban', ?)");
    $stmt->execute([$order_id, $total]);

    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);


    $to = $user_email;
    $subject = "Instruções de Pagamento - Pedido #$order_id";
    
    $message = "
    <html>
    <head>
        <title>Instruções de Pagamento por IBAN</title>
    </head>
    <body>
        <h2>Olá, $recipient_name!</h2>
        <p>Obrigado por seu pedido #$order_id.</p>
        
        <h3>Resumo do Pedido:</h3>
        <p>Total: R$ " . number_format($total, 2, ',', '.') . "</p>
        <p>Método de Pagamento: Transferência Bancária (IBAN)</p>
        
        <h3>Instruções para Pagamento:</h3>
        <p>Por favor, realize a transferência para a seguinte conta bancária:</p>
        
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <th>Banco</th>
                <td>" . BANCO_NOME . "</td>
            </tr>
            <tr>
                <th>IBAN</th>
                <td><strong>" . IBAN_NUMERO . "</strong></td>
            </tr>
            <tr>
                <th>Titular</th>
                <td>" . CONTA_TITULAR . "</td>
            </tr>
            <tr>
                <th>Valor</th>
                <td>R$ " . number_format($total, 2, ',', '.') . "</td>
            </tr>
            <tr>
                <th>Referência</th>
                <td>Pedido #$order_id</td>
            </tr>
        </table>
        
        <p><strong>Importante:</strong> Utilize o número do pedido (#$order_id) como referência no pagamento.</p>
        
        <p>Assim que o pagamento for confirmado, seu pedido será processado e enviado.</p>
        
        <p>Você pode verificar o status do seu pedido a qualquer momento em sua área de cliente.</p>
        
        <p>Atenciosamente,<br>Equipe " . SITE_NAME . "</p>
    </body>
    </html>
    ";
    
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . STORE_EMAIL . "\r\n";
    $headers .= "Reply-To: " . STORE_EMAIL . "\r\n";
    
    
    $mail_sent = mail($to, $subject, $message, $headers);
    
    if (!$mail_sent) {
        
        error_log("Falha ao enviar email de pagamento para $user_email");
    }

    $_SESSION['order_id'] = $order_id;
    $_SESSION['success'] = "Pedido realizado com sucesso! Um email com as instruções de pagamento por IBAN foi enviado para $user_email.";
    header('Location: success.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center">Finalizar Pedido</h2>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="address" class="form-label">Endereço de Entrega</label>
            <input type="text" id="address" name="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telefone</label>
            <input type="text" id="phone" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="delivery_method" class="form-label">Método de Entrega</label>
            <select id="delivery_method" name="delivery_method" class="form-select" required>
                <option value="standard">Entrega Padrão</option>
                <option value="express">Entrega Expressa</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Observações</label>
            <textarea id="notes" name="notes" class="form-control"></textarea>
        </div>

        <input type="hidden" name="payment_method" value="iban">

        <div class="alert alert-info">
            <h5>Método de Pagamento</h5>
            <p>Transferência Bancária (IBAN)</p>
            <p>PT50 0002 0123 1234 5678 9015 4</p>
        </div>

        <button type="submit" name="confirm_order" class="btn btn-primary">Confirmar Pedido</button>
    </form>
</div>

</body>
</html>