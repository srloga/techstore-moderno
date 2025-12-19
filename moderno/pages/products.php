<?php
// ==================================================
// 21. pages/products.php
// ==================================================
require_once dirname(__DIR__) . '/config/config.php';

$products = getProducts();

ob_start();
echo hero([
    'title' => 'Todos os Produtos',
    'subtitle' => count($products) . ' produtos disponíveis'
]);

echo section([
    'content' => productGrid($products, 4)
]);

$content = ob_get_clean();
echo layout(['title' => 'Produtos'], $content);
?>