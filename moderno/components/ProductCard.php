<?php
// components/ProductCard.php
require_once __DIR__ . '/Component.php';

class ProductCard extends Component {
    protected function template() {
        return __DIR__ . '/templates/product-card.php';
    }
}