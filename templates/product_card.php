<?php if (!isset($product)) return; ?>
<div class="card">
    <img src="/assets/images/<?= htmlspecialchars($product['imagem'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($product['nome']) ?>">
    <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($product['nome']) ?></h5>
        <p class="card-text">€<?= number_format($product['preco'], 2, ',', '.') ?></p>
        <a href="/product.php?id=<?= $product['id'] ?>" class="btn-primary" style="margin-right: 5px;">Ver Detalhes</a>
        <form id="addToCartForm-<?= $product['id'] ?>" action="/cart.php" method="POST" style="display: inline;">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="add_to_cart" value="1">
            <button type="button" class="btn-primary" onclick="confirmAddToCart(<?= $product['id'] ?>)">Adicionar</button>
        </form>
    </div>
</div>

<script>
function confirmAddToCart(productId) {
    if (confirm("Produto adicionado ao carrinho! Deseja ir para o carrinho?")) {
        document.getElementById('addToCartForm-' + productId).submit();
    } else {
        fetch('/cart.php', {
            method: 'POST',
            body: new FormData(document.getElementById('addToCartForm-' + productId))
        }).then(() => {
            alert("Produto adicionado com sucesso!");
        });
    }
}
</script>
