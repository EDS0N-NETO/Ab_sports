<?php
require_once 'includes/header.php';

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
?>
<style>
    :root {
        --primary: #0056b3; 
        --dark: #0d0d0d;    
        --light: #1a1a1a;   
        --gray: #cccccc;    
    }

    body {
        background-color: var(--light);
        color: var(--gray);
        font-family: 'Inter', sans-serif;
    }

    h1, h2, h3 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: #fff;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #fff;
        transition: background-color 0.3s, transform 0.2s;
    }

i    .btn-primary:hover {
        background-color: #003d80;
        border-color: #003d80;
        transform: translateY(-2px);
    }

    .alert {
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        color: #fff;
    }

    .alert-danger {
        background-color: #7c0a0a;
    }

    .alert-warning {
        background-color: #806000;
    }

   
    #product-image {
        width: 100%;
        max-width: 600px;
        height: auto;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.6);
    }

    
    .product-thumbnails {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 20px;
        overflow: hidden;
        position: relative;
    }

    .thumbnail {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 2px solid #444;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s ease, border 0.3s ease;
    }

    .thumbnail:hover {
        transform: scale(1.1);
        border-color: var(--primary);
    }

    .left-arrow, .right-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(13, 13, 13, 0.9);
        border: none;
        padding: 12px;
        cursor: pointer;
        font-size: 20px;
        color: #fff;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
        transition: background-color 0.3s;
    }

    .left-arrow { left: 10px; }
    .right-arrow { right: 10px; }

    .left-arrow:hover, .right-arrow:hover {
        background-color: var(--primary);
    }

    .product-colors label {
        color: #fff;
        margin-bottom: 0.5rem;
        display: inline-block;
    }

    .color-button {
        border-radius: 50%;
        border: 2px solid #888;
        width: 40px;
        height: 40px;
        cursor: pointer;
        transition: transform 0.2s, border-color 0.3s;
    }

    .color-button:hover {
        transform: scale(1.2);
        border-color: var(--primary);
    }

    .text-muted {
        color: #aaa !important;
    }

    .text-success {
        color: var(--primary) !important;
    }

    form button i {
        margin-right: 5px;
    }
</style>


<div class="row my-5">
    <div class="col-md-6">
        
        <?php 
        
        $stmtImages = $pdo->prepare("SELECT image FROM product_images WHERE product_id = ? LIMIT 6");
        $stmtImages->execute([$product['id']]);
        $images = $stmtImages->fetchAll();
        
        if ($images) {
            $mainImage = "assets/uploads/" . htmlspecialchars($images[0]['image']); 
            echo "<img id='product-image' src='$mainImage' class='img-fluid rounded mb-3' alt='Imagem principal'>";
        } else {
            echo "<div class='alert alert-warning'>Nenhuma imagem encontrada para este produto.</div>";
        }
        ?>

        
        <div class="product-thumbnails">
            <button class="btn btn-sm left-arrow" id="prev-image">&#8592;</button>
            <?php foreach ($images as $index => $image) { ?>
                <img src="assets/uploads/<?= htmlspecialchars($image['image']) ?>" class="img-thumbnail thumbnail" data-index="<?= $index ?>" alt="Imagem <?= $index + 1 ?>">
            <?php } ?>
            <button class="btn btn-sm right-arrow" id="next-image">&#8594;</button>
        </div>

        
        <div class="product-colors mb-3 mt-4">
            <label><strong>Cores disponíveis:</strong></label><br>
            <?php
            
            $stmtColors = $pdo->prepare("
                SELECT c.id, c.name 
                FROM colors c
                JOIN product_variants pv ON pv.color_id = c.id
                WHERE pv.product_id = ?
            ");
            $stmtColors->execute([$product['id']]);
            $colors = $stmtColors->fetchAll();

            if (!$colors) {
                echo "<div class='alert alert-warning'>Nenhuma cor encontrada para este produto.</div>";
            } else {
                foreach ($colors as $color) {
                    echo "<button class='color-button btn btn-sm me-2' data-color-id='{$color['id']}' style='background-color: {$color['name']};'></button>";
                }
            }
            ?>
        </div>

    </div>

    <div class="col-md-6">
        <h2><?= htmlspecialchars($product['nome']) ?></h2>
        <p class="text-muted"><?= htmlspecialchars($product['descricao']) ?></p>
        <h4 class="text-success">€<?= number_format($product['preco'], 2, ',', '.') ?></h4>

        <form action="cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-cart-plus"></i> Adicionar ao Carrinho</button>
        </form>
    </div>
</div>

<style>
    :root {
        --primary: #0056b3; 
        --dark: #0d0d0d;    
        --light: #1a1a1a;   
        --gray: #cccccc;   
    }

    
    .color-button {
        border-radius: 50%;
        border: 2px solid #777;
        width: 40px;
        height: 40px;
        cursor: pointer;
        transition: transform 0.3s ease, border-color 0.3s ease;
        background-color: #fff;
    }

    .color-button:hover {
        transform: scale(1.2);
        border-color: var(--primary);
    }

    
    #product-image {
        width: 100%;
        max-width: 600px;
        height: auto;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.5);
        background-color: var(--light);
    }

    
    .product-thumbnails {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 20px;
        overflow: hidden;
        position: relative;
    }

    .thumbnail {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 2px solid #555;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.3s ease, border-color 0.3s ease;
    }

    .thumbnail:hover {
        transform: scale(1.1);
        border-color: var(--primary);
    }

    .left-arrow, .right-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(13, 13, 13, 0.9);
        border: none;
        padding: 10px;
        cursor: pointer;
        font-size: 20px;
        color: #fff;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        transition: background-color 0.3s, transform 0.2s;
    }

    .left-arrow { left: 10px; }
    .right-arrow { right: 10px; }

    .left-arrow:hover, .right-arrow:hover {
        background-color: var(--primary);
        transform: scale(1.1);
    }
</style>


<script>
    document.querySelectorAll('.thumbnail').forEach((button, index) => {
        button.addEventListener('click', function () {
            const imageUrl = this.src.replace("thumb_", ""); 
            document.getElementById('product-image').src = imageUrl;
        });
    });

   
    let currentImageIndex = 0;
    const images = document.querySelectorAll('.thumbnail');

    document.getElementById('prev-image').addEventListener('click', function () {
        currentImageIndex = (currentImageIndex === 0) ? images.length - 1 : currentImageIndex - 1;
        document.getElementById('product-image').src = images[currentImageIndex].src.replace("thumb_", "");
    });

    document.getElementById('next-image').addEventListener('click', function () {
        currentImageIndex = (currentImageIndex === images.length - 1) ? 0 : currentImageIndex + 1;
        document.getElementById('product-image').src = images[currentImageIndex].src.replace("thumb_", "");
    });

    
    document.querySelectorAll('.color-button').forEach(button => {
        button.addEventListener('click', function () {
            const colorId = this.getAttribute('data-color-id');
            fetch(`api/getProductImages.php?color_id=${colorId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.mainImage) {
                        document.getElementById('product-image').src = data.mainImage;
                    }
                });
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>
