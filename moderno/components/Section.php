<?php
// components/Section.php
require_once __DIR__ . '/Component.php';

class Section extends Component {
    protected function template() {
        return __DIR__ . '/templates/section.php';
    }
}