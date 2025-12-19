<?php
// ==================================================
// 22. pages/offers.php
// ==================================================
require_once dirname(__DIR__) . '/config/config.php';

$offers = getProducts(['sale' => true]);

ob_start();
echo hero([
    'title' => 'Ofertas <span class="highlight">Especiais</span>',
    'subtitle' => 'Descontos imperdíveis!'
]);

echo section([
    'content' => productGrid($offers, 3)
]);

$content = ob_get_clean();
echo layout(['title' => 'Ofertas'], $content);
?>