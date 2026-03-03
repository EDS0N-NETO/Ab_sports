<?php
require_once '../includes/header.php';
requireAdmin();

$categorias = [
    'Jordan 1' => ['subcategory_id' => 1, 'url_path' => '../jordan/jordan1.php'],
    'Air Force 1' => ['subcategory_id' => 2, 'url_path' => '../airforce/af1.php'],
    'Air Force High' => ['subcategory_id' => 3, 'url_path' => '../jordan/afhigh.php'],
    'Jordan 4' => ['subcategory_id' => 4, 'url_path' => '../jordan/jordan4.php'],
    'Jordan 11' => ['subcategory_id' => 5, 'url_path' => '../jordan/jordan11.php'],
    'Jordan Travis' => ['subcategory_id' => 6, 'url_path' => '../jordan/jordantravis.php'],
    'Jordan 10' => ['subcategory_id' => 7, 'url_path' => '../jordan/jordan10.php'],
    'Dunk Low' => ['subcategory_id' => 8, 'url_path' => '../nike/dunklow.php'],
    'Dunk High' => ['subcategory_id' => 9, 'url_path' => '../nike/dunkhigh.php'],
    'Dior B22' => ['subcategory_id' => 10, 'url_path' => '../dior/diorb22.php'],
    'Dior B30' => ['subcategory_id' => 11, 'url_path' => '../dior/diorb30.php'],
    'Crocs McQueen' => ['subcategory_id' => 12, 'url_path' => '../crocs/mcqueen.php'],
    'Asics' => ['subcategory_id' => 13, 'url_path' => '../asics/asics.php'],
    'LV Trainners' => ['subcategory_id' => 14, 'url_path' => '../lv/trainners.php'],
    'LV Skatters' => ['subcategory_id' => 15, 'url_path' => '../lv/skatters.php'],
    'LV Rally' => ['subcategory_id' => 16, 'url_path' => '../lv/rally.php'],
    'LV Portofino' => ['subcategory_id' => 17, 'url_path' => '../lv/portofino.php'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = sanitizeInput($_POST['nome']);
    $descricao = sanitizeInput($_POST['descricao']);
    $preco = floatval($_POST['preco']);
    $stock = intval($_POST['stock']);

    $categoria_selecionada = $_POST['categoria_nome'];
    $subcategory_id = $categorias[$categoria_selecionada]['subcategory_id'];
    $url_path = $categorias[$categoria_selecionada]['url_path'];

    $stmt = $pdo->prepare("INSERT INTO products (nome, descricao, preco, stock, subcategory_id, url_path) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $descricao, $preco, $stock, $subcategory_id, $url_path]);
    $product_id = $pdo->lastInsertId();

    $colors = $_POST['colors'] ?? [];
    $sizes = $_POST['sizes'] ?? [];

    foreach ($colors as $color_id) {
        foreach ($sizes as $size_id) {
            $stmt = $pdo->prepare("INSERT INTO product_variants (product_id, color_id, size_id, stock) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product_id, $color_id, $size_id, $stock]);
        }
    }

    if (!empty($_POST['new_color'])) {
        $new_color = sanitizeInput($_POST['new_color']);
        $stmt = $pdo->prepare("INSERT INTO colors (name) VALUES (?)");
        $stmt->execute([$new_color]);
        $new_color_id = $pdo->lastInsertId();
        foreach ($sizes as $size_id) {
            $stmt = $pdo->prepare("INSERT INTO product_variants (product_id, color_id, size_id, stock) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product_id, $new_color_id, $size_id, $stock]);
        }
    }

    if (!empty($_POST['new_size'])) {
        $new_size = sanitizeInput($_POST['new_size']);
        $stmt = $pdo->prepare("INSERT INTO sizes (size) VALUES (?)");
        $stmt->execute([$new_size]);
        $new_size_id = $pdo->lastInsertId();
        foreach ($colors as $color_id) {
            $stmt = $pdo->prepare("INSERT INTO product_variants (product_id, color_id, size_id, stock) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product_id, $color_id, $new_size_id, $stock]);
        }
    }

    
    if (isset($_FILES['imagem']) && count($_FILES['imagem']['name']) > 0) {
        foreach ($_FILES['imagem']['name'] as $key => $imageName) {
            if ($_FILES['imagem']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = pathinfo($imageName, PATHINFO_EXTENSION);
                $nomeImagem = uniqid() . '.' . $ext;
                $filePath = "../assets/uploads/" . $nomeImagem;
                if (move_uploaded_file($_FILES['imagem']['tmp_name'][$key], $filePath)) {
                    $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
                    $stmt->execute([$product_id, $nomeImagem]);
                }
            }
        }
    }

    $success = "Produto adicionado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>
    <style>
body {
    background-color: #111;
    color: #f0f0f0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

form {
    background-color: #1c1c1c;
    padding: 30px;
    border-radius: 12px;
    max-width: 800px;
    margin: 30px auto;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #ffffff;
}

label {
    color: #cccccc;
    font-weight: 500;
    margin-top: 10px;
}

input[type="text"],
input[type="number"],
input[type="file"],
textarea,
select {
    background-color: #2a2a2a;
    color: #f0f0f0;
    border: 1px solid #444;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    width: 100%;
}

select[multiple] {
    height: auto;
    max-height: 180px;
    overflow-y: auto;
}

button.btn-success {
    background-color: #00c853;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: bold;
    color: white;
    transition: background-color 0.3s ease;
}

button.btn-success:hover {
    background-color: #00e676;
    box-shadow: 0 0 10px #00e676;
}

.alert-success {
    background-color: #2e7d32;
    color: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 10px #1b5e20;
    text-align: center;
}
    </style>
</head>
<body>
<br>
<h2>Adicionar Produto</h2>

<?php if (isset($success)): ?>
    <div class="alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Nome do produto</label>
    <input type="text" name="nome" required>

    <label>Descrição</label>
    <textarea name="descricao" required></textarea>

    <label>Preço</label>
    <input type="number" name="preco" step="0.01" required>

    <label>Stock total</label>
    <input type="number" name="stock" required>

    <label>Categoria / Modelo</label>
    <select name="categoria_nome" required>
        <option value="">-- Selecionar --</option>
        <?php foreach ($categorias as $nome => $dados): ?>
            <option value="<?= $nome ?>"><?= $nome ?></option>
        <?php endforeach; ?>
    </select>

    <label>Cores Disponíveis</label>
    <select name="colors[]" multiple required>
        <?php
        $cores = $pdo->query("SELECT * FROM colors")->fetchAll();
        foreach ($cores as $cor) {
            echo "<option value='{$cor['id']}'>{$cor['name']}</option>";
        }
        ?>
    </select>

    <label>Tamanhos Disponíveis</label>
    <select name="sizes[]" multiple required>
        <?php
        $tamanhos = $pdo->query("SELECT * FROM sizes")->fetchAll();
        foreach ($tamanhos as $tamanho) {
            echo "<option value='{$tamanho['id']}'>{$tamanho['size']}</option>";
        }
        ?>
    </select>

    <label>Imagens do Produto</label>
    <input type="file" name="imagem[]" multiple required>

    <label>Adicionar Nova Cor (opcional)</label>
    <input type="text" name="new_color">

    <label>Adicionar Novo Tamanho (opcional)</label>
    <input type="text" name="new_size">

    <button type="submit" class="btn-success">Adicionar Produto</button>
</form>

<?php require_once '../includes/footer.php'; ?>
</body>
</html>
