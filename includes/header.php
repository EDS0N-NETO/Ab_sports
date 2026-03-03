<?php
ob_start(); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';
require_once 'functions.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>AB SPORTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
    transition: background-color 0.3s, color 0.3s;
}

body.light-mode {
    background-color: #f0f2f5;
    color: #121212;
}

body.dark-mode {
    background-color: #1e1e1e;
    color: #f0f2f5;
}

.navbar-dark.bg-dark {
    background-color: #1e1e1e !important;
}

.navbar {
    padding: 1rem 2rem;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
}

.navbar .navbar-brand {
    font-weight: 700;
    font-size: 1.7rem;
    color: #ffffff !important;
}

.navbar .nav-link {
    color: #cccccc;
    font-weight: 500;
}

.navbar .nav-link:hover {
    color:white;
    text-decoration: underline;
}

form.d-flex input[type="search"] {
    border: 1px solid #333333;
    background-color: #2c2c2c;
    color: #ffffff;
    border-radius: 25px;
    padding: 0.5rem 1rem;
    font-size: 1rem;
}

form.d-flex button {
    background-color: #161616;
    border: none;
    border-radius: 50%;
    padding: 0.75rem;
    margin-left: 10px;
    cursor: pointer;
}

form.d-flex button:hover {
    background-color: #161616;
}

.card {
    background-color: #2c2c2c;
    color: #ffffff;
    border: none;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
    animation: pulse 0.5s ease-in-out;
}

.card-title {
    font-weight: bold;
    color: #ffffff;
}

.card-text {
    color: #bbbbbb;
}

.card-footer {
    background-color: #1e1e1e;
    text-align: center;
}

.card-footer .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    color: #ffffff;
    font-weight: bold;
}

.card-footer .btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

h1, h2, h3 {
    font-weight: 700;
    color: #ffffff;
}

p {
    color: #bbbbbb;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.dropdown-menu {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 1000px;
    max-width: 90vw;
    background-color: #2c2c2c;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, transform 0.3s ease;
    padding: 2rem 1rem;
    border-radius: 10px;
    z-index: 1000;
}

.nav-item.dropdown:hover .dropdown-menu {
    display: block;
    opacity: 1;
    visibility: visible;
    transform: translate(-50%, 0);
}

.dropdown-menu .container {
    max-width: 1200px;
    margin: 0 auto;
}

.dropdown-menu .dropdown-item {
    color: #ffffff;
    font-size: 0.875rem;
    padding: 0.25rem 0;
}

.dropdown-menu .dropdown-item:hover {
    color: white;
    background-color: transparent;
}

.dropdown-menu .row {
    display: flex;
    flex-wrap: nowrap;
    justify-content: space-between;
    gap: 2rem;
    margin: 0;
}

.dropdown-menu .col {
    flex: 1;
    min-width: 150px;
    padding: 0 1rem;
}

@media (max-width: 768px) {
    .dropdown-menu .row-cols-md-3 {
        row-gap: 2rem;
    }
}

.dropdown-menu h6 {
    color: #ffffff;
    margin-bottom: 0.75rem;
    font-size: 0.875rem;
    letter-spacing: 1px;
}
</style>

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand ms-auto" href="/index.php">AB SPORTS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="novidadesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Produtos
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <div class="container">
              <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
                <div class="col">
                  <h6 class="text-uppercase fw-bold">Nike</h6>
                  <a class="dropdown-item" href="/tenis/jordan.php">Jordan</a>
                  <a class="dropdown-item" href="/tenis/af1.php">Air Force</a>
                  <a class="dropdown-item" href="/tenis/nikedunk.php">Nike Dunk</a>
                </div>
                <div class="col">
                  <h6 class="text-uppercase fw-bold">Dior</h6>
                  <a class="dropdown-item" href="/tenis/dior22.php">Dior B22</a>
                  <a class="dropdown-item" href="/tenis/dior30.php">Dior B30</a>
                </div>
                <div class="col">
                  <h6 class="text-uppercase fw-bold">Crocs</h6>
                  <a class="dropdown-item" href="/tenis/mcqueen.php">Mcqueen</a>
                </div>
                <div class="col">
                  <h6 class="text-uppercase fw-bold">Louis Vuitton</h6>
                  <a class="dropdown-item" href="/tenis/trainers.php">Trainers</a>
                </div>
              </div>
            </div>
          </ul>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <?php if (isLoggedIn()): ?>
            <?php if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                <li class="nav-item"><a class="nav-link" href="/admin/index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/products.php">Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/users.php">Utilizadores</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/orders.php">Encomendas</a></li>
                <li class="nav-item"><a class="nav-link" href="/logout.php">Sair</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="/profile.php">Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="/logout.php">Sair</a></li>
                <li class="nav-item"><a class="nav-link" href="/cart.php"><i class="fa fa-shopping-cart"></i></a></li>

            <?php endif; ?>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/login.php">Entrar</a></li>
            <li class="nav-item"><a class="nav-link" href="/register.php">Registar</a></li>
        <?php endif; ?>
      </ul>

      <form class="d-flex ms-3" method="GET" action="/search.php">
          <input class="form-control me-2" type="search" name="q" placeholder="Pesquisar..." aria-label="Pesquisar">
          <button class="btn btn-outline-warning" type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>
  </div>
</nav>

<script>
    const body = document.body;
    const navbar = document.getElementById('mainNavbar');
    const toggleBtn = document.getElementById('toggleModeBtn');

    function setMode(mode) {
        if (mode === 'dark') {
            body.classList.add('dark-mode');
            body.classList.remove('light-mode');
            navbar.classList.remove('light-mode');
        } else {
            body.classList.add('light-mode');
            body.classList.remove('dark-mode');
            navbar.classList.add('light-mode');
        }
        localStorage.setItem('theme', mode);
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const currentMode = body.classList.contains('dark-mode') ? 'dark' : 'light';
            const newMode = currentMode === 'dark' ? 'light' : 'dark';
            setMode(newMode);
        });
    }

    const savedMode = localStorage.getItem('theme') || 'dark';
    setMode(savedMode);
</script>
</body>
</html>
