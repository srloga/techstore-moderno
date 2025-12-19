<?php
// components/Card.php
require_once __DIR__ . '/Component.php';

class Card extends Component {
    protected function template() {
        return __DIR__ . '/templates/card.php';
    }
}