<?php
// ==================================================
// 17. components/templates/layout.php
// ==================================================
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TechStore' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="<?= BASE_URL ?>" class="logo">
                <div class="logo-icon">🗲</div>
                <span>TechStore</span>
            </a>
            
            <nav>
                <a href="<?= BASE_URL ?>">Home</a>
                <a href="<?= BASE_URL ?>pages/products.php">Produtos</a>
                <a href="<?= BASE_URL ?>pages/offers.php">Ofertas</a>
            </nav>
            
            <div class="header-actions">
                <button class="theme-toggle" title="Alternar tema">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="cart-icon" title="Carrinho">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" style="display: none;">0</span>
                </div>
            </div>
        </div>
    </header>
    
    <main>
        <?= $content ?? '' ?>
    </main>
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>🗲 TechStore</h3>
                    <p class="text-muted">Sua loja de tecnologia premium</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 TechStore. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
    
    <script src="<?= BASE_URL ?>public/js/main.js"></script>
    <?= $scripts ?? '' ?>
</body>
</html>