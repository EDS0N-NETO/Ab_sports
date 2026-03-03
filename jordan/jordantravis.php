<?php
require_once '../includes/header.php';

$slug = 'jordantravis'; 

$stmt = $pdo->prepare("SELECT id, name FROM subcategories WHERE slug = ?");
$stmt->execute([$slug]);
$subcat = $stmt->fetch();

if (!$subcat) {
    echo "<h2>Subcategoria não encontrada.</h2>";
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, 
           (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) as imagem_principal
    FROM products p 
    WHERE p.subcategory_id = ?
");
$stmt->execute([$subcat['id']]);
$produtos = $stmt->fetchAll();
?>

<style>
body {
    background-color: #111;
    color: #f0f0f0;
}
h2 {
    text-align: center;
    margin-top: 20px;
}
.produtos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    padding: 30px;
}
.produto {
    background-color: #1e1e1e;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    transition: transform 0.2s ease;
}
.produto:hover {
    transform: scale(1.02);
}
.produto img {
    max-width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}
.produto h3 {
    margin: 10px 0 5px;
}
.produto a {
    color: inherit;
    text-decoration: none;
}
</style>

<h2>Produtos: <?= htmlspecialchars($subcat['name']) ?></h2>

<div class="produtos">
    <?php foreach ($produtos as $produto): ?>
        <div class="produto">
            <a href="../produto.php?id=<?= $produto['id'] ?>">
                <img src="../assets/uploads/<?= htmlspecialchars($produto['imagem_principal']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                <p>€<?= number_format($produto['preco'], 2) ?></p>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
