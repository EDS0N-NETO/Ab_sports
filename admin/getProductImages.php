<?php

$color_id = intval($_GET['color_id']);
$stmt = $pdo->prepare("SELECT image FROM product_variants WHERE color_id = ?");
$stmt->execute([$color_id]);
$images = $stmt->fetchAll();

if ($images) {
    echo json_encode(['mainImage' => '../assets/uploads/' . $images[0]['image']]);
}
?>
