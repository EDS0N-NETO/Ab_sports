<?php
require_once 'includes/header.php';
requireLogin(); 


$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<style>
    body {
        margin: 0;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background-color: #121212;
        color: #ffffff;
    }

    .main-container {
        padding: 3rem 2rem;
        max-width: 1000px;
        margin: auto;
    }

    h2 {
        font-size: 2rem;
        margin-bottom: 2rem;
        color: #ffffff;
        border-bottom: 2px solid #2a2a2a;
        padding-bottom: 0.5rem;
    }

    .order-container {
        background-color: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        transition: background-color 0.3s ease;
        color: #ffffff;
    }

    .order-container:hover {
        background-color: #232323;
    }

    .order-header {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #ffffff;
        border-left: 4px solid #4c8bf5;
        padding-left: 1rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.8rem;
        font-size: 0.95rem;
        border-bottom: 1px solid #2a2a2a;
        padding-bottom: 0.5rem;
        color: #ffffff;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item span {
        word-break: break-word;
        color: #ffffff;
    }

    .order-item strong {
        color: #ffffff;
        font-weight: 600;
    }

    .order-status {
        font-size: 1rem;
        color: #ffffff;
        margin-top: 1.5rem;
        font-weight: 500;
    }

    h4 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-size: 1.1rem;
        color: #ffffff;
    }

    .btn {
        padding: 10px 18px;
        font-size: 0.95rem;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        background-color: #4c8bf5;
        color: #ffffff;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #3a6fd8;
    }

    p {
        font-size: 1rem;
        text-align: center;
        margin-top: 2rem;
        color: #ffffff;
    }
</style>

<div class="main-container">
    <h2>Meus Pedidos</h2>

    <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-container">
                <div class="order-header">
                    <strong>Pedido #<?= htmlspecialchars($order['id']) ?></strong><br>
                    Data: <?= date("d/m/Y", strtotime($order['data_pedido'])) ?>
                </div>

                <div class="order-item"><span>Nome do Destinatário: </span><span><?= htmlspecialchars($order['recipient_name'] ?: 'Não informado') ?></span></div>
                <div class="order-item"><span>Endereço: </span><span><?= htmlspecialchars($order['address'] ?: 'Não informado') ?></span></div>
                <div class="order-item"><span>Telefone: </span><span><?= htmlspecialchars($order['phone'] ?: 'Não informado') ?></span></div>
                <div class="order-item"><span>Método de Entrega: </span><span><?= htmlspecialchars($order['delivery_method'] ?: 'Não informado') ?></span></div>
                <div class="order-item"><span>Observações: </span><span><?= htmlspecialchars($order['notes'] ?: 'Sem observações') ?></span></div>

                <div class="order-status">
                    Status do Pedido: <strong><?= htmlspecialchars($order['status_pedido'] ?: 'Não informado') ?></strong>
                </div>

                <h4>Itens do Pedido</h4>
                <div class="order-item" style="font-weight: bold;">
                    <span>Produto</span>
                    <span>Qtd</span>
                    <span>Preço</span>
                    <span>Total</span>
                </div>

                <?php
                $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $stmt->execute([$order['id']]);
                $orderItems = $stmt->fetchAll();

                $somaTotal = 0;
                ?>

                <?php foreach ($orderItems as $item): ?>
                    <?php
                    $preco = floatval($item['preco_unitario']);
                    $qtd = intval($item['quantidade']);
                    $total = $preco * $qtd;
                    $somaTotal += $total;
                    ?>
                    <div class="order-item">
                        <span><?= htmlspecialchars($item['produto_nome']) ?></span>
                        <span><?= $qtd ?></span>
                        <span>€<?= number_format($preco, 2, ',', '.') ?></span>
                        <span>€<?= number_format($total, 2, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="order-item" style="margin-top: 1.5rem;">
                    <strong>Total do Pedido: €<?= number_format($somaTotal, 2, ',', '.') ?></strong>
                </div>

                <div class="order-item"><span>Forma de Pagamento: </span><span><?= htmlspecialchars($order['payment_method'] ?: 'Não informado') ?></span></div>
                <div class="order-item"><span>Status do Pagamento: </span><span><?= htmlspecialchars($order['payment_status'] ?: 'Não informado') ?></span></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Você não tem pedidos feitos.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
