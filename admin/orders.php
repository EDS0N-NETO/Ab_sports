<?php
require_once '../includes/header.php';
requireAdmin();


$orders = $pdo->query("
    SELECT o.id, o.total, o.created_at, u.nome AS cliente_nome
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Encomendas - Painel Administrativo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    
    :root {
        --primary: #ff6a3d; 
        --dark: #121212; /
        --light: #1e1e1e; 
        --gray: #aaa; 
        --gray-dark: #2a2a2a; 
        --hover-light: #333; 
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
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2rem;
        color: #ddd;
        background-color: var(--dark); 
        border-radius: 8px; 
        overflow: hidden; 
    }

    th, td {
        padding: 12px 15px;
        border-bottom: 1px solid var(--gray-dark);
        text-align: left;
    }

    th {
        background-color: var(--dark); 
        color: #fff;
        font-weight: bold;
        text-transform: uppercase; 
    }

    td {
        color: #ccc; 
    }

    tr:hover {
        background-color: var(--hover-light); 
        transform: scale(1.02); 
        transition: all 0.2s ease-in-out;
    }

    
    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: background 0.2s, transform 0.2s ease-in-out;
        text-transform: uppercase; 
    }

   
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .btn-primary:hover {
        background-color: #e65427;
        border-color: #e65427;
        transform: scale(1.05); 
    }

    
    .btn-info {
        background-color: #007bff;
        color: #fff;
        font-size: 0.85rem;
    }

    .btn-info:hover {
        background-color: #0069d9;
        transform: scale(1.05);
    }

    
    .navbar {
        background-color: var(--dark);
        border-bottom: 1px solid var(--gray-dark);
    }

    
    footer {
        position: fixed;
        width: 100%;
        bottom: 0;
        background-color: var(--dark);
        color: var(--gray);
        text-align: center;
        padding: 1rem 0;
        border-top: 1px solid var(--gray-dark);
    }

    .card {
        background-color: var(--dark);
        border: 1px solid var(--gray-dark);
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .card-header {
        background-color: var(--primary);
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        padding: 1rem;
    }

    .card-body {
        padding: 1rem;
        color: var(--gray);
    }

    .badge {
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 12px;
        text-transform: capitalize;
    }

    .badge-secondary {
        background-color: #6c757d;
        color: #fff;
    }
  </style>

</head>
<body>

  <h2>Encomendas</h2>

  <table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Data</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['cliente_nome']) ?></td>
            <td>€<?= number_format($o['total'], 2, ',', '.') ?></td>
            <td><?= date("d/m/Y H:i", strtotime($o['created_at'])) ?></td>
            <td>
                <a href="order_details.php?order_id=<?= $o['id'] ?>" class="btn btn-info btn-sm">Ver Detalhes</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
  </table>

  <?php require_once '../includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
