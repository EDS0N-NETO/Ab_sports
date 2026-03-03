<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$id = intval($_GET['id']);


$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: products.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = floatval($_POST['preco']);
    $stock = intval($_POST['stock']);
    $subcategory_id = intval($_POST['subcategory_id']);

    try {
        $stmt = $pdo->prepare("UPDATE products SET nome = ?, descricao = ?, preco = ?, stock = ?, subcategory_id = ? WHERE id = ?");
        $stmt->execute([$nome, $descricao, $preco, $stock, $subcategory_id, $id]);
        
        $_SESSION['success'] = "Produto atualizado com sucesso!";
        header("Location: products.php");
        exit();
    } catch (PDOException $e) {
        $error = "Erro ao atualizar produto: " . $e->getMessage();
    }
}


$subcategories = $pdo->query("SELECT * FROM subcategories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto - AB SPORTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        :root {
            --bg: #f8f9fa;
            --card-bg: #ffffff;
            --border: #e0e0e0;
            --accent: #161616;
            --accent-hover: #000000;
        }
        body {
            background-color: var(--bg);
            font-family: 'Inter', sans-serif;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 15px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .card-header {
            background-color: var(--accent);
            color: white;
            padding: 18px 25px;
            font-weight: 600;
            font-size: 1.2rem;
        }
        .card-body {
            padding: 30px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #444;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(22, 22, 22, 0.1);
        }
        .btn-primary {
            background-color: var(--accent);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .alert {
            border-radius: 8px;
        }
        textarea.form-control {
            min-height: 120px;
        }
        .img-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 1px solid var(--border);
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">
            Editar Produto
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="nome" class="form-label">Nome do Produto</label>
                    <input type="text" class="form-control" id="nome" name="nome" 
                           value="<?= htmlspecialchars($produto['nome']) ?>" required>
                </div>

                <div class="mb-4">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control" id="descricao" name="descricao" 
                              rows="4" required><?= htmlspecialchars($produto['descricao']) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="preco" class="form-label">Preço (€)</label>
                        <input type="number" step="0.01" class="form-control" id="preco" 
                               name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" class="form-control" id="stock" 
                               name="stock" value="<?= htmlspecialchars($produto['stock']) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="subcategory_id" class="form-label">Subcategoria</label>
                    <select class="form-control" id="subcategory_id" name="subcategory_id" required>
                        <option value="">Selecione uma subcategoria</option>
                        <?php foreach ($subcategories as $subcat): ?>
                            <option value="<?= $subcat['id'] ?>" 
                                <?= $subcat['id'] == $produto['subcategory_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subcat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-5">
                    <a href="products.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Atualizar Produto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>