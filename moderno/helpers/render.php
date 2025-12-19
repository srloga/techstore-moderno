<?php
// helpers/render.php

// Carregar componentes uma única vez
require_once BASE_PATH . 'components/Component.php';
require_once BASE_PATH . 'components/Hero.php';
require_once BASE_PATH . 'components/ProductCard.php';
require_once BASE_PATH . 'components/Section.php';
require_once BASE_PATH . 'components/Grid.php';
require_once BASE_PATH . 'components/Card.php';
require_once BASE_PATH . 'components/Button.php';
require_once BASE_PATH . 'components/Layout.php';

function hero($data) {
    return (new Hero($data))->render();
}

function productCard($product) {
    return (new ProductCard(['product' => $product]))->render();
}

function section($data) {
    return (new Section($data))->render();
}

function grid($columns, $content, $class = '') {
    return (new Grid(['columns' => $columns, 'content' => $content, 'class' => $class]))->render();
}

function card($data) {
    return (new Card($data))->render();
}

function button($data) {
    return (new Button($data))->render();
}

function productGrid($products, $columns = 3) {
    $items = '';
    foreach ($products as $product) {
        $items .= productCard($product);
    }
    return grid($columns, $items);
}

function layout($data, $content) {
    return (new Layout(array_merge($data, ['content' => $content])))->render();
}