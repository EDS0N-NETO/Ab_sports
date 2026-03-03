<?php
require_once '../includes/header.php';
requireAdmin();


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>Produto inválido.</div>";
    require_once 'includes/footer.php';
    exit;
}

$id = intval($_GET['id']);


$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='alert alert-warning'>Produto não encontrado.</div>";
    require_once 'includes/footer.php';
    exit;
}


$stmtImages = $pdo->prepare("SELECT image FROM product_images WHERE product_id = ?");
$stmtImages->execute([$id]);
$images = $stmtImages->fetchAll();

foreach ($images as $image) {
    
    $filePath = "../assets/uploads/" . $image['image'];
    if (file_exists($filePath)) {
        unlink($filePath); 
    }
}


$stmtDeleteImages = $pdo->prepare("DELETE FROM product_images WHERE product_id = ?");
$stmtDeleteImages->execute([$id]);


$stmtDeleteVariants = $pdo->prepare("DELETE FROM product_variants WHERE product_id = ?");
$stmtDeleteVariants->execute([$id]);

$stmtDeleteProduct = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmtDeleteProduct->execute([$id]);


echo "<div class='alert alert-success'>Produto excluído com sucesso!</div>";

require_once '../includes/footer.php';
?>
