<?php
// builder/PageBuilder.php

require_once __DIR__ . '/../helpers/render.php';

class PageBuilder {
    private $sections = [];
    private $layout = 'default';
    private $title = '';
    private $meta = [];
    private $scripts = '';
    
    public function title($title) {
        $this->title = $title;
        return $this;
    }
    
    public function layout($layout) {
        $this->layout = $layout;
        return $this;
    }
    
    public function meta($key, $value) {
        $this->meta[$key] = $value;
        return $this;
    }
    
    public function scripts($scripts) {
        $this->scripts .= $scripts;
        return $this;
    }
    
    public function addSection($type, $data) {
        $this->sections[] = [
            'type' => $type,
            'data' => $data
        ];
        return $this;
    }
    
    // Métodos específicos para cada tipo de seção
    public function hero($data) {
        return $this->addSection('hero', $data);
    }
    
    public function products($data) {
        return $this->addSection('products', $data);
    }
    
    public function banner($data) {
        return $this->addSection('banner', $data);
    }
    
    public function features($data) {
        return $this->addSection('features', $data);
    }
    
    public function newsletter($data = []) {
        return $this->addSection('newsletter', $data);
    }
    
    public function build() {
        $content = '';
        
        foreach ($this->sections as $section) {
            $content .= $this->renderSection($section['type'], $section['data']);
        }
        
        return layout([
            'title' => $this->title,
            'meta' => $this->meta,
            'scripts' => $this->scripts
        ], $content);
    }
    
    private function renderSection($type, $data) {
        switch ($type) {
            case 'hero':
                return hero($data);
                
            case 'products':
                return $this->renderProducts($data);
                
            case 'banner':
                return $this->renderBanner($data);
                
            case 'features':
                return $this->renderFeatures($data);
                
            case 'newsletter':
                return $this->renderNewsletter($data);
                
            default:
                return '';
        }
    }
    
    private function renderProducts($data) {
        $products = $data['products'] ?? [];
        $title = $data['title'] ?? 'Produtos';
        $subtitle = $data['subtitle'] ?? '';
        $columns = $data['columns'] ?? 3;
        
        return section([
            'title' => $title,
            'subtitle' => $subtitle,
            'content' => productGrid($products, $columns)
        ]);
    }
    
    private function renderBanner($data) {
        ob_start();
        ?>
        <section class="promo-banner">
            <div class="container">
                <div class="banner-content">
                    <div class="banner-text">
                        <h2><?= $data['title'] ?? '' ?></h2>
                        <p><?= $data['text'] ?? '' ?></p>
                        <?php if (isset($data['button'])): ?>
                            <?= button($data['button']) ?>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($data['image'])): ?>
                        <div class="banner-image">
                            <img src="<?= $data['image'] ?>" alt="<?= $data['alt'] ?? 'Banner' ?>">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
    
    private function renderFeatures($data) {
        $features = $data['features'] ?? [];
        $title = $data['title'] ?? 'Por que escolher-nos?';
        
        ob_start();
        ?>
        <section class="features-section">
            <div class="container">
                <?php if ($title): ?>
                    <h2 class="section-title"><?= $title ?></h2>
                <?php endif; ?>
                
                <div class="features-grid">
                    <?php foreach ($features as $feature): ?>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-<?= $feature['icon'] ?? 'check' ?>"></i>
                            </div>
                            <h3><?= $feature['title'] ?? '' ?></h3>
                            <p><?= $feature['description'] ?? '' ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
    
    private function renderNewsletter($data) {
        ob_start();
        ?>
        <section class="newsletter-section">
            <div class="container">
                <div class="newsletter-card">
                    <h2><?= $data['title'] ?? 'Receba Novidades' ?></h2>
                    <p><?= $data['text'] ?? 'Inscreva-se para receber ofertas exclusivas e novidades' ?></p>
                    <form class="newsletter-form" action="/subscribe" method="POST">
                        <div class="form-group">
                            <input type="email" 
                                   name="email" 
                                   placeholder="Seu email" 
                                   required
                                   class="form-control">
                            <button type="submit" class="btn btn-primary">
                                Inscrever
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
}
?>