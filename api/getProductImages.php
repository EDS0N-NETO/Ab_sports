<?php
require_once '../includes/db.php';

if (isset($_GET['color_id']) && is_numeric($_GET['color_id'])) {
    $colorId = intval($_GET['color_id']);
    $stmt = $pdo->prepare("
        SELECT pi.image 
        FROM product_images pi
        JOIN product_variants pv ON pv.product_id = pi.product_id
        WHERE pv.color_id = ? 
        AND pi.product_id = ?
    ");
    $stmt->execute([$colorId, $_GET['product_id']]);
    $images = $stmt->fetchAll();

    $response = [];
    if ($images) {
        
        $response['mainImage'] = "assets/uploads/" . $images[0]['image'];
    }

    echo json_encode($response);
}
