<?php
// components/Button.php
require_once __DIR__ . '/Component.php';

class Button extends Component {
    protected function template() {
        return __DIR__ . '/templates/button.php';
    }
}