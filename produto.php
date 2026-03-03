<?php

require_once 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2>Produto inválido.</h2>";
    exit;
}

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    echo "<h2>Produto não encontrado.</h2>";
    exit;
}

$stmt = $pdo->prepare("SELECT image FROM product_images WHERE product_id = ?");
$stmt->execute([$id]);
$imagens = $stmt->fetchAll();
?>

<style>
body {
    background-color: #111;
    color: #f0f0f0;
    font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    line-height: 1.6;
}

.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background-color: #1c1c1c;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.product-header {
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #333;
}

.product-header h2 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #fff;
}

.product-info p {
    margin-bottom: 12px;
    color: #ddd;
}

.price {
    font-size: 24px;
    color: #f13535;
    font-weight: bold;
}

.stock {
    color: #4CAF50;
    font-weight: 500;
}


.image-carousel {
    position: relative;
    margin: 30px 0;
    overflow: hidden;
    border-radius: 12px;
}

.carousel-container {
    display: flex;
    transition: transform 0.5s ease;
}

.carousel-image {
    min-width: 100%;
    height: 400px;
    object-fit: contain;
    background-color: #222;
    padding: 10px;
    border-radius: 8px;
}

.carousel-nav {
    position: absolute;
    top: 50%;
    width: 100%;
    display: flex;
    justify-content: space-between;
    transform: translateY(-50%);
}

.carousel-btn {
    background-color: rgba(0, 0, 0, 0.6);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 15px;
    transition: all 0.3s ease;
}

.carousel-btn:hover {
    background-color: rgba(241, 53, 53, 0.8);
    transform: scale(1.1);
}

.carousel-dots {
    display: flex;
    justify-content: center;
    margin-top: 15px;
}

.dot {
    width: 10px;
    height: 10px;
    background-color: #444;
    border-radius: 50%;
    margin: 0 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.dot.active {
    background-color: #f13535;
}


.size-select {
    margin: 25px 0;
}

.size-select label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #fff;
}

.size-select select {
    width: 100%;
    padding: 12px 15px;
    background-color: #222;
    color: white;
    border: 1px solid #444;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.size-select select:focus {
    border-color: #f13535;
    outline: none;
}

.add-to-cart {
    display: block;
    width: 100%;
    padding: 15px;
    background-color: #f13535;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    margin-top: 20px;
}

.add-to-cart:hover {
    background-color: #ff4c4c;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(241, 53, 53, 0.3);
}

@media (max-width: 768px) {
    .container {
        margin: 20px 15px;
        padding: 20px;
    }
    
    .carousel-image {
        height: 300px;
    }
}
</style>

<div class="container">
    <div class="product-header">
        <h2><?= htmlspecialchars($produto['nome']) ?></h2>
    </div>
    
    <div class="product-info">
        <p><?= htmlspecialchars($produto['descricao']) ?></p>
        <p class="price"><strong>Preço:</strong> €<?= number_format($produto['preco'], 2) ?></p>
        <p class="stock"><strong>Stock:</strong> <?= $produto['stock'] ?> unidades</p>
    </div>

    <?php if (!empty($imagens)): ?>
    <div class="image-carousel">
        <div class="carousel-container" id="carousel">
            <?php foreach ($imagens as $img): ?>
                <img src="assets/uploads/<?= htmlspecialchars($img['image']) ?>" alt="Imagem do produto" class="carousel-image">
            <?php endforeach; ?>
        </div>
        
        <div class="carousel-nav">
            <button class="carousel-btn" id="prevBtn">&#10094;</button>
            <button class="carousel-btn" id="nextBtn">&#10095;</button>
        </div>
        
        <div class="carousel-dots" id="dots-container">
            <?php foreach ($imagens as $index => $img): ?>
                <span class="dot <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>"></span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <form action="cart.php" method="POST">
        <input type="hidden" name="product_id" value="<?= $produto['id'] ?>">

        <div class="size-select">
            <label for="size">Escolhe o tamanho:</label>
            <select name="size" id="size" required>
                <option value="">-- Seleciona um tamanho --</option>
                <option value="38">38</option>
                <option value="39">39</option>
                <option value="40">40</option>
                <option value="41">41</option>
                <option value="42">42</option>
                <option value="43">43</option>
                <option value="44">44</option>
            </select>
        </div>

        <button type="submit" class="add-to-cart">Adicionar ao Carrinho</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('carousel');
    const images = document.querySelectorAll('.carousel-image');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    let currentIndex = 0;
    const totalImages = images.length;
    
    function updateCarousel() {
        carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    
    
    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % totalImages;
        updateCarousel();
    });
    
    
    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + totalImages) % totalImages;
        updateCarousel();
    });
    
    
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            currentIndex = parseInt(dot.getAttribute('data-index'));
            updateCarousel();
        });
    });
    
    
    let interval = setInterval(() => {
        currentIndex = (currentIndex + 1) % totalImages;
        updateCarousel();
    }, 5000);
    
    
    const carouselContainer = document.querySelector('.image-carousel');
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(interval);
    });
    
    carouselContainer.addEventListener('mouseleave', () => {
        interval = setInterval(() => {
            currentIndex = (currentIndex + 1) % totalImages;
            updateCarousel();
        }, 5000);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>