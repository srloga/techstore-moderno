<?php
// ==================================================
// 20. pages/home.php
// ==================================================
require_once dirname(__DIR__) . '/config/config.php';

$products = getProducts(['featured' => true]);

ob_start();
echo hero([
    'type' => 'premium',
    'title' => 'Bem-vindo à TechStore',
    'subtitle' => 'Os melhores produtos de tecnologia'
]);

echo section([
    'title' => 'Em Destaque',
    'content' => productGrid($products, 3)
]);

$content = ob_get_clean();
echo layout(['title' => 'Home'], $content);
?>