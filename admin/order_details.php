<?php
require_once '../includes/header.php';
requireAdmin();

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);

    
    $stmt = $pdo->prepare("SELECT o.*, u.nome AS cliente_nome, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if ($order) {
        
        $stmt = $pdo->prepare("SELECT oi.* FROM order_items oi WHERE oi.order_id = ?");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll();
    } else {
        $_SESSION['error'] = 'Encomenda não encontrada.';
        header('Location: orders.php');
        exit;
    }
} else {
    $_SESSION['error'] = 'ID da encomenda não especificado.';
    header('Location: orders.php');
    exit;
}
?>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}


:root {
    --primary: #ff6a3d;
    --dark: #121212;
    --light: #1e1e1e;
    --gray: #aaa;
}


body {
    background-color: var(--light);
    color: var(--gray);
    padding-bottom: 60px;
}


h1, h2, h3 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #fff;
}


table {
    width: 80%; 
    margin: 0 auto; 
    border-collapse: collapse;
    margin-bottom: 2rem;
    color: #ddd;
    background-color: var(--dark); 
}

th, td {
    padding: 12px 15px;
    border-bottom: 1px solid #2a2a2a;
}

th {
    background-color: var(--dark); 
    color: #fff;
    text-align: left;
    font-weight: bold;
}

td {
    color: #ccc; 
}

tr:hover {
    background-color: var(--light); 
}


.btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background 0.2s;
}


.btn-primary {
    background-color: var(--primary);
    border-color: var(--primary);
    color: #fff;
}

.btn-primary:hover {
    background-color: #e65427;
    border-color: #e65427;
}


.btn-info {
    background-color: #007bff;
    color: #fff;
    font-size: 0.85rem;
}

.btn-info:hover {
    background-color: #0069d9;
}


.navbar {
    background-color: var(--dark);
    border-bottom: 1px solid #2a2a2a;
}


footer {
    position: fixed;
    width: 100%;
    bottom: 0;
    background-color: var(--dark);
    color: var(--gray);
    text-align: center;
    padding: 1rem 0;
    border-top: 1px solid #2a2a2a;
}
</style>

<h2 class="mb-4">Detalhes da Encomenda #<?= $order['id'] ?></h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary text-white">Informações da Encomenda</div>
            <div class="card-body">
                <p><strong>Cliente:</strong> <?= htmlspecialchars($order['cliente_nome']) ?> (<?= $order['email'] ?>)</p>
                <p><strong>Total:</strong> €<?= number_format($order['total'], 2, ',', '.') ?></p>
                <p><strong>Data:</strong> <?= date("d/m/Y H:i", strtotime($order['created_at'])) ?></p>
                <p><strong>Status:</strong> <span class="badge bg-secondary"><?= ucfirst($order['estado']) ?></span></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-success text-white">Informações de Entrega</div>
            <div class="card-body">
                <p><strong>Endereço:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
                <p><strong>Telefone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p><strong>Método de Entrega:</strong> <?= ucfirst($order['delivery_method']) ?></p>
                <p><strong>Observações:</strong> <?= $order['notes'] ? nl2br(htmlspecialchars($order['notes'])) : '<em>Nenhuma</em>' ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Itens da Encomenda</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço Unitário</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['produto_nome']) ?></td> 
                        <td><?= $item['quantidade'] ?></td>
                        <td>€<?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                        <td>€<?= number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
