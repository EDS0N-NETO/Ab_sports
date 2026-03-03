<?php
session_start();
require 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);

    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ? AND size IS NULL");
    $stmt->execute([$user_id, $product_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantidade = quantidade + 1 WHERE user_id = ? AND product_id = ? AND size IS NULL");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantidade) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    }

    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['size'])) {
    $product_id = intval($_POST['product_id']);
    $size = $_POST['size'];

    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ? AND size = ?");
    $stmt->execute([$user_id, $product_id, $size]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart SET quantidade = quantidade + 1 WHERE user_id = ? AND product_id = ? AND size = ?");
        $stmt->execute([$user_id, $product_id, $size]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantidade, size) VALUES (?, ?, 1, ?)");
        $stmt->execute([$user_id, $product_id, $size]);
    }

    header("Location: cart.php");
    exit();
}


if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND id = ?");
    $stmt->execute([$user_id, $cart_id]);
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['quantidade'] as $cart_id => $quantidade) {
        $quantidade = intval($quantidade);
        $cart_id = intval($cart_id);

        if ($quantidade > 0) {
            $stmt = $pdo->prepare("UPDATE cart SET quantidade = ? WHERE id = ?");
            $stmt->execute([$quantidade, $cart_id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
            $stmt->execute([$cart_id]);
        }
    }
    header("Location: cart.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT c.id, p.nome AS produto_nome, p.preco AS price, c.quantidade, c.size
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Carrinho</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #1b1b1b;
            color: #f0f0f0;
            padding: 20px;
            border-radius: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #444;
            text-align: left;
        }
        th {
            background-color: #333;
        }
        input[type="number"] {
            width: 60px;
        }
        button, .btn-checkout {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background-color: #f13535;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover, .btn-checkout:hover {
            background-color: #ff4c4c;
        }
        .btn-checkout {
            text-decoration: none;
            display: inline-block;
            margin-left: 0;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>O teu carrinho</h1>

    <?php if (empty($cart_items)) : ?>
        <p>O carrinho está vazio.</p>
    <?php else : ?>
        <form method="POST">
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Tamanho</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Total</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['produto_nome']) ?></td>
                            <td><?= htmlspecialchars($item['size'] ?? '-') ?></td>
                            <td><?= number_format($item['price'], 2) ?> €</td>
                            <td>
                                <input type="number" name="quantidade[<?= $item['id'] ?>]" value="<?= $item['quantidade'] ?>" min="1">
                            </td>
                            <td><?= number_format($item['price'] * $item['quantidade'], 2) ?> €</td>
                            <td>
                                <a href="cart.php?remove=<?= $item['id'] ?>" onclick="return confirm('Remover este produto?')">Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p><strong>Total: <?= number_format($total, 2) ?> €</strong></p>
            <button type="submit" name="update">Atualizar Carrinho</button>
        </form>
        <form action="checkout.php" method="get">
            <button type="submit" class="btn-checkout">Finalizar Compra</button>
        </form>

      <?php endif; ?>
  </div>

  <?php include 'includes/footer.php'; ?>
  </body>
  </html>
