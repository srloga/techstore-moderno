<?php
// components/Layout.php
require_once __DIR__ . '/Component.php';

class Layout extends Component {
    protected function template() {
        return __DIR__ . '/templates/layout.php';
    }
}