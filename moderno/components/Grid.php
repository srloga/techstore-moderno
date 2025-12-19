<?php
// components/Grid.php
require_once __DIR__ . '/Component.php';

class Grid extends Component {
    protected function template() {
        return __DIR__ . '/templates/grid.php';
    }
}