<?php
// components/Hero.php
require_once __DIR__ . '/Component.php';

class Hero extends Component {
    protected function template() {
        return __DIR__ . '/templates/hero.php';
    }
}
