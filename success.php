<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/header.php';


if (!isset($_SESSION['order_id'])) {
    $_SESSION['error'] = 'Pedido não encontrado!';
    header('Location: index.php');
    exit;
}

$order_id = $_SESSION['order_id'];


$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['error'] = 'Pedido não encontrado!';
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();


$stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ?");
$stmt->execute([$order_id]);
$payment = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pedido Concluído</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center">Pedido #<?= $order['id'] ?> Concluído!</h2>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <h5>Detalhes do Pedido</h5>
            <p><strong>Nome do Destinatário:</strong> <?= htmlspecialchars($order['recipient_name']) ?></p>
            <p><strong>Endereço:</strong> <?= htmlspecialchars($order['address']) ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
            <p><strong>Método de Entrega:</strong> <?= htmlspecialchars($order['delivery_method']) ?></p>
            <p><strong>Observações:</strong> <?= htmlspecialchars($order['notes'] ?: 'Nenhuma observação') ?></p>
            <p><strong>Status do Pedido:</strong> <?= ucfirst($order['estado']) ?></p>
        </div>

        <div class="col-md-6">
            <h5>Itens do Pedido</h5>
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Produto</th>
                        <th>Qtd</th>
                        <th>Preço</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['order_id']) ?></td>
                            <td><?= $item['quantidade'] ?></td>
                            <td>€<?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                            <td>€<?= number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h5 class="mt-4">Total do Pedido</h5>
            <p><strong>Total:</strong> €<?= number_format($order['total'], 2, ',', '.') ?></p>
        </div>
    </div>

    <div class="mt-5">
        <h5>Informações de Pagamento</h5>
        <?php if ($payment): ?>
            <p><strong>Status do Pagamento:</strong> <?= ucfirst($payment['status']) ?></p>
            <p><strong>Método de Pagamento:</strong> <?= htmlspecialchars($payment['payment_method']) ?></p>
            <p><strong>Valor Pago:</strong> €<?= number_format($payment['amount'], 2, ',', '.') ?></p>
        <?php else: ?>
            <p class="alert alert-warning">Ainda não foi realizado o pagamento ou as informações não estão disponíveis.</p>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <a href="index.php" class="btn btn-outline-primary">Voltar à Página Inicial</a>
        <a href="orders.php" class="btn btn-outline-secondary">Ver Meus Pedidos</a>
    </div>

</div>

</body>
</html>
