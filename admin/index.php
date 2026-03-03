<?php
require_once '../includes/header.php';
requireAdmin();

$conexao = mysqli_connect('localhost', 'root', '', 'ab_sports');
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

$queryProdutos = "SELECT * FROM products"; 
$resultProdutos = mysqli_query($conexao, $queryProdutos);

if (!$resultProdutos) {
    die("Erro na consulta ao banco de dados: " . mysqli_error($conexao));
}


$produtos = mysqli_fetch_all($resultProdutos, MYSQLI_ASSOC);
$totalProdutos = count($produtos);  


$queryUtilizadores = "SELECT * FROM users"; 
$resultUtilizadores = mysqli_query($conexao, $queryUtilizadores);

if (!$resultUtilizadores) {
    die("Erro na consulta ao banco de dados: " . mysqli_error($conexao));
}

$utilizadores = mysqli_fetch_all($resultUtilizadores, MYSQLI_ASSOC);
$totalUtilizadores = count($utilizadores);  


$queryEncomendas = "SELECT * FROM orders"; 
$resultEncomendas = mysqli_query($conexao, $queryEncomendas);

if (!$resultEncomendas) {
    die("Erro na consulta ao banco de dados: " . mysqli_error($conexao));
}

$encomendas = mysqli_fetch_all($resultEncomendas, MYSQLI_ASSOC);
$totalEncomendas = count($encomendas);  
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Painel Administrativo - AB SPORTS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
        --primary: #161616;        
        --secondary: #161616;      
        --light-bg: #f8f9fa;       
        --dark-text: #212529;      
        --gray: #6c757d;           
        --border-color: #e0e0e0;   
        --highlight: #161616;      
        --footer-bg: #343a40;      
        --footer-text: #ffffff;  
    }

    
    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--light-bg);
        color: var(--dark-text);
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    h2 {
        color: white;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    
    .card {
        cursor: pointer;
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
        background-color: var(--light-bg);
    }

    .card .card-body {
        padding: 1.25rem;
    }

    .card h5 {
        color: var(--primary);
        font-weight: 600;
    }

    .card-text {
        color: var(--gray);
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    
    .bg-primary {
        background-color: var(--highlight) !important;
    }

    .bg-success {
        background-color: var(--secondary) !important;
    }

    .bg-dark {
        background-color: var(--secondary) !important;
    }

    
    .collapse .card-body {
        background:  #161616;
        border: 1px black;
        border-radius: 0 0 0.5rem 0.5rem;
        padding: 1rem;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #e0e0e0;
        padding: 0.5rem 1rem;
        color: var(--dark-text);
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .collapse h6 {
        color: var(--primary);
        margin-bottom: 0.75rem;
        font-weight: 600;
    }

    
    footer {
        background: var(--footer-bg);
        color: var(--footer-text);
        text-align: center;
        padding: 1rem 0;
        border-top: 1px solid var(--border-color);
        font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <h2>Painel Administrativo</h2>
    <div class="row">
      
      <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow-sm" data-bs-toggle="collapse" data-bs-target="#produtosCollapse">
          <div class="card-body">
            <h5 class="card-title">Produtos</h5>
            <p class="card-text"><?= $totalProdutos ?> no total</p>
          </div>
        </div>
        <div class="collapse" id="produtosCollapse">
          <div class="card card-body">
            <h6>Últimos Produtos</h6>
            <ul class="list-group list-group-flush">
              <?php foreach ($produtos as $p): ?>
                <li class="list-group-item"><?= htmlspecialchars($p['nome']) ?> - €<?= number_format($p['preco'],2,',','.') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow-sm" data-bs-toggle="collapse" data-bs-target="#utilizadoresCollapse">
          <div class="card-body">
            <h5 class="card-title">Utilizadores</h5>
            <p class="card-text"><?= $totalUtilizadores ?> registados</p>
          </div>
        </div>
        <div class="collapse" id="utilizadoresCollapse">
          <div class="card card-body">
            <h6>Últimos Utilizadores</h6>
            <ul class="list-group list-group-flush">
              <?php foreach ($utilizadores as $u): ?>
                <li class="list-group-item"><?= htmlspecialchars($u['nome']) ?> - <?= htmlspecialchars($u['email']) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card text-white bg-dark mb-3 shadow-sm" data-bs-toggle="collapse" data-bs-target="#encomendasCollapse">
          <div class="card-body">
            <h5 class="card-title">Encomendas</h5>
            <p class="card-text"><?= $totalEncomendas ?> recebidas</p>
          </div>
        </div>
        <div class="collapse" id="encomendasCollapse">
          <div class="card card-body">
            <h6>Últimas Encomendas</h6>
            <ul class="list-group list-group-flush">
              <?php foreach ($encomendas as $e): ?>
                <li class="list-group-item">#<?= $e['id'] ?> - Cliente: <?= $e['user_id'] ?> - €<?= number_format($e['total'],2,',','.') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php require_once '../includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
