<?php
// ==================================================
// 12. components/templates/product-card.php
// ==================================================
?>
<?php
$discount = 0;
if (isset($product['oldPrice']) && $product['oldPrice']) {
    $discount = round((($product['oldPrice'] - $product['price']) / $product['oldPrice']) * 100);
}
?>
<div class="product-card">
    <div class="product-badges">
        <?php if (isset($product['isSale']) && $product['isSale']): ?>
            <span class="badge badge-danger">
                <i class="fas fa-fire"></i> -<?= $discount ?>%
            </span>
        <?php endif; ?>
        <?php if (isset($product['isNew']) && $product['isNew']): ?>
            <span class="badge badge-success">
                <i class="fas fa-star"></i> NOVO
            </span>
        <?php endif; ?>
    </div>
    
    <div class="product-image-container">
        <img src="<?= htmlspecialchars($product['image']) ?>" 
             alt="<?= htmlspecialchars($product['name']) ?>" 
             class="product-image">
    </div>
    
    <div class="product-content">
        <p class="product-category">
            <i class="<?= $product['category_icon'] ?? 'fas fa-box' ?>"></i>
            <?= htmlspecialchars($product['category']) ?>
        </p>
        
        <h3 class="product-name">
            <?= htmlspecialchars($product['name']) ?>
        </h3>
        
        <?php if (isset($product['rating'])): ?>
            <div class="product-rating">
                <div class="star-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?= $i <= round($product['rating']) ? 'filled' : '' ?>">
                            <i class="fas fa-star"></i>
                        </span>
                    <?php endfor; ?>
                    <span class="rating-value"><?= number_format($product['rating'], 1) ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="product-price">
            <span class="price-current">
                €<?= number_format($product['price'], 2, ',', '.') ?>
            </span>
            <?php if (isset($product['oldPrice']) && $product['oldPrice']): ?>
                <span class="price-old">
                    €<?= number_format($product['oldPrice'], 2, ',', '.') ?>
                </span>
            <?php endif; ?>
        </div>
        
        <div class="product-actions">
            <button class="btn btn-primary btn-small add-to-cart-btn" 
                    data-product-id="<?= $product['id'] ?>">
                <i class="fas fa-shopping-cart"></i> Adicionar
            </button>
            <button class="btn btn-secondary btn-small wishlist-btn" 
                    data-product-id="<?= $product['id'] ?>">
                <i class="far fa-heart"></i>
            </button>
        </div>
    </div>
</div>