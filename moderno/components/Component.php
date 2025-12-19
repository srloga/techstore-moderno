<?php
// components/Component.php
class Component {
    protected $data = [];
    protected $slots = [];
    
    public function __construct($data = []) {
        $this->data = $data;
    }
    
    public function with($key, $value) {
        $this->data[$key] = $value;
        return $this;
    }
    
    public function slot($name, $content) {
        $this->slots[$name] = $content;
        return $this;
    }
    
    public function render() {
        extract($this->data);
        extract($this->slots);
        ob_start();
        include $this->template();
        return ob_get_clean();
    }
    
    protected function template() {
        return '';
    }
    
    public function __toString() {
        return $this->render();
    }
}
?>

<?php
// ==================================================
// 4. components/Hero.php
// ==================================================
?>
<?php
// components/Hero.php
class Hero extends Component {
    protected function template() {
        return __DIR__ . '/templates/hero.php';
    }
}
?>