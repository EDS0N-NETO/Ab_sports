<?php
ob_start(); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once 'includes/config.php';
require_once 'includes/functions.php';


$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';


if ($searchQuery) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        
        $sql = "SELECT * FROM products WHERE nome LIKE :query OR descricao LIKE :query LIMIT 20";
        $stmt = $pdo->prepare($sql);
        $searchTerm = "%" . $searchQuery . "%";
        $stmt->bindParam(':query', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
} else {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Pesquisa - AB SPORTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #f0f0f0;
            --primary-hover: #f0f0f0;
            --dark-bg: #121212;
            --card-bg: #1c1c1c;
            --text-color: #f0f0f0;
            --text-secondary: #ccc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #111;
            color: var(--text-color);
            min-height: 100vh;
        }

        #mainNavbar {
            background-color: var(--dark-bg);
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }

        #mainNavbar .navbar-brand {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.5rem;
        }

        #mainNavbar .navbar-nav .nav-link {
            color: var(--text-color);
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        #mainNavbar .navbar-nav .nav-link:hover {
            color: var(--primary-color);
        }

        #mainNavbar .navbar-toggler {
            border-color: rgba(255,255,255,0.1);
        }

        #mainNavbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .search-form .form-control {
            border-radius: 25px;
            border: 2px solid #333;
            padding-left: 20px;
            background-color: #222;
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        .search-form .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(241, 53, 53, 0.25);
            background-color: #2a2a2a;
            color: white;
        }

        .search-form .btn {
            border-radius: 25px;
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .search-form .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .search-title {
            font-size: 2rem;
            color: var(--text-color);
            margin-bottom: 30px;
            font-weight: 600;
        }

        .search-title strong {
            color: var(--primary-color);
        }

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--card-bg);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
            background-color: #222;
        }

        .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title {
            font-size: 1.1rem;
            color: var(--text-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card-text {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: 15px;
            flex-grow: 1;
        }

        .product-price {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.2rem;
            margin: 10px 0;
        }

        .card-body .btn {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 15px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: auto;
        }

        .card-body .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(241, 53, 53, 0.3);
        }

        .container {
            max-width: 1200px;
            padding-bottom: 50px;
        }

        .no-results {
            text-align: center;
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-top: 50px;
            padding: 30px;
            background-color: var(--card-bg);
            border-radius: 12px;
        }

        .no-results i {
            font-size: 2rem;
            margin-bottom: 15px;
            display: block;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .search-title {
                font-size: 1.5rem;
                text-align: center;
            }
            
            .card-img-top {
                height: 180px;
            }
            
            .card-title {
                font-size: 1rem;
            }

            .card-text {
                font-size: 0.85rem;
            }
            
            .search-form {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="/index.php">AB SPORTS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/profile.php"><i class="fas fa-user me-1"></i> Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="/cart.php"><i class="fas fa-shopping-cart me-1"></i> Carrinho</a></li>
                    <li class="nav-item"><a class="nav-link" href="/logout.php"><i class="fas fa-sign-out-alt me-1"></i> Sair</a></li>
                </ul>
                <form class="d-flex search-form" method="GET" action="/search.php">
                    <input class="form-control me-2" type="search" name="q" placeholder="Pesquisar..." aria-label="Pesquisar" value="<?php echo htmlspecialchars($searchQuery); ?>">
                    <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="search-title">Resultados para: <strong>"<?php echo htmlspecialchars($searchQuery); ?>"</strong></h1>
        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['imagem']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['nome']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['nome']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['descricao'], 0, 100)); ?>...</p>
                                <div class="product-price">€<?php echo number_format($product['preco'], 2); ?></div>
                                <a href="/produto.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <?php if ($searchQuery): ?>
                    <div class="col-12">
                        <div class="no-results">
                            <i class="fas fa-search-minus"></i>
                            <p>Nenhum produto encontrado para "<?php echo htmlspecialchars($searchQuery); ?>"</p>
                            <p class="mt-3"><a href="/index.php" class="btn btn-outline-primary">Voltar à loja</a></p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-12">
                        <div class="no-results">
                            <i class="fas fa-search"></i>
                            <p>Digite algo para pesquisar</p>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const currentPage = window.location.pathname.split('/').pop();
            
            navLinks.forEach(link => {
                if (link.getAttribute('href').includes(currentPage)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>

</html>
<?php ob_end_flush(); ?>