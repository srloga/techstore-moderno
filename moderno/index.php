<?php
// ==================================================
// 18. index.php (RAIZ)
// ==================================================
require_once __DIR__ . '/config/config.php';

$featuredProducts = getProducts(['featured' => true, 'limit' => 6]);

ob_start();
echo hero([
    'type' => 'premium',
    'badge' => '<i class="fas fa-bolt"></i> NOVA COLEÇÃO 2025',
    'title' => 'Tecnologia que <span class="highlight-gradient">Inspira</span> o Futuro',
    'subtitle' => 'Descubra gadgets inovadores e produtos premium para o seu estilo de vida digital.',
    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600'
]);

echo section([
    'id' => 'featured',
    'title' => 'Produtos em <span class="highlight">Destaque</span>',
    'subtitle' => 'Os mais vendidos e melhor avaliados',
    'content' => productGrid($featuredProducts, 3)
]);

$content = ob_get_clean();

echo layout(['title' => 'TechStore - Home'], $content);
?>