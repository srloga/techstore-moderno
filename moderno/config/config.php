<?php
// config/config.php
session_start();
date_default_timezone_set('Europe/Lisbon');

// Caminhos
define('BASE_URL', 'http://localhost/moderno/');
define('BASE_PATH', dirname(__DIR__) . '/');
define('PUBLIC_PATH', BASE_PATH . 'public/');

// Diretórios
define('CACHE_DIR', BASE_PATH . 'cache/');
define('DATA_DIR', BASE_PATH . 'data/');

// Criar diretórios se não existirem
$dirs = [CACHE_DIR, DATA_DIR];
foreach ($dirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Arquivos de dados
define('PRODUCTS_FILE', DATA_DIR . 'products.json');
define('USERS_FILE', DATA_DIR . 'users.json');
define('ORDERS_FILE', DATA_DIR . 'orders.json');

// Debug (desativar em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload CORRIGIDO
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . 'components/' . $class . '.php',
        BASE_PATH . 'api/' . $class . '.php',
        BASE_PATH . 'utils/' . $class . '.php',
        BASE_PATH . 'middleware/' . $class . '.php',
        BASE_PATH . 'builder/' . $class . '.php'
    ];
    
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    return false;
});

// Inicializar dados
function initData() {
    // Produtos
    if (!file_exists(PRODUCTS_FILE)) {
        $products = [
            [
                'id' => 1,
                'name' => 'Headphones Premium Wireless',
                'price' => 299.99,
                'oldPrice' => 349.99,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300',
                'category' => 'Áudio',
                'category_icon' => 'fas fa-headphones',
                'rating' => 4.8,
                'stock' => 15,
                'isSale' => true,
                'isNew' => false,
                'isFeatured' => true,
                'description' => 'Headphones premium com cancelamento de ruído ativo e bateria de 30 horas.'
            ],
            [
                'id' => 2,
                'name' => 'Smartwatch Series 7 Pro',
                'price' => 399.00,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300',
                'category' => 'Wearables',
                'category_icon' => 'fas fa-clock',
                'rating' => 4.9,
                'stock' => 23,
                'isSale' => false,
                'isNew' => true,
                'isFeatured' => true,
                'description' => 'Smartwatch com tela AMOLED, GPS integrado e monitoramento avançado de saúde.'
            ],
            [
                'id' => 3,
                'name' => 'Câmera Mirrorless 4K',
                'price' => 1299.00,
                'oldPrice' => 1499.00,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=300',
                'category' => 'Fotografia',
                'category_icon' => 'fas fa-camera',
                'rating' => 4.7,
                'stock' => 8,
                'isSale' => true,
                'isNew' => false,
                'isFeatured' => true,
                'description' => 'Câmera mirrorless profissional com gravação 4K 60fps e sensor full-frame.'
            ],
            [
                'id' => 4,
                'name' => 'Laptop Ultra Slim Developer Edition',
                'price' => 1899.00,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300',
                'category' => 'Computadores',
                'category_icon' => 'fas fa-laptop',
                'rating' => 5.0,
                'stock' => 12,
                'isSale' => false,
                'isNew' => true,
                'isFeatured' => true,
                'description' => 'Laptop ultra fino com processador de última geração, 32GB RAM e SSD 1TB.'
            ],
            [
                'id' => 5,
                'name' => 'VR Headset Pro X',
                'price' => 599.00,
                'image' => 'https://images.unsplash.com/photo-1617802690658-1173a812650d?w=300',
                'category' => 'Gaming',
                'category_icon' => 'fas fa-vr-cardboard',
                'rating' => 4.6,
                'stock' => 18,
                'isSale' => false,
                'isNew' => false,
                'isFeatured' => true,
                'description' => 'Headset VR com resolução 4K por olho e campo de visão de 120 graus.'
            ],
            [
                'id' => 6,
                'name' => 'Drone 4K Professional',
                'price' => 799.00,
                'image' => 'https://images.unsplash.com/photo-1473968512647-3e447244af8f?w=300',
                'category' => 'Drones',
                'category_icon' => 'fas fa-helicopter',
                'rating' => 4.5,
                'stock' => 10,
                'isSale' => false,
                'isNew' => false,
                'isFeatured' => true,
                'description' => 'Drone profissional com câmera 4K estabilizada e autonomia de 30 minutos.'
            ],
            [
                'id' => 7,
                'name' => 'Mechanical Keyboard RGB',
                'price' => 159.99,
                'oldPrice' => 199.99,
                'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=300',
                'category' => 'Periféricos',
                'category_icon' => 'fas fa-keyboard',
                'rating' => 4.7,
                'stock' => 25,
                'isSale' => true,
                'isNew' => false,
                'isFeatured' => false,
                'description' => 'Teclado mecânico com switches personalizáveis e iluminação RGB.'
            ],
            [
                'id' => 8,
                'name' => 'Mouse Gamer Pro',
                'price' => 89.99,
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=300',
                'category' => 'Periféricos',
                'category_icon' => 'fas fa-mouse',
                'rating' => 4.8,
                'stock' => 30,
                'isSale' => false,
                'isNew' => true,
                'isFeatured' => false,
                'description' => 'Mouse gamer com sensor óptico de alta precisão e 16.000 DPI.'
            ]
        ];
        file_put_contents(PRODUCTS_FILE, json_encode($products, JSON_PRETTY_PRINT));
    }
    
    // Usuários
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([], JSON_PRETTY_PRINT));
    }
    
    // Pedidos
    if (!file_exists(ORDERS_FILE)) {
        file_put_contents(ORDERS_FILE, json_encode([], JSON_PRETTY_PRINT));
    }
}

initData();

// Funções auxiliares
function getProducts($filters = []) {
    $products = json_decode(file_get_contents(PRODUCTS_FILE), true);
    
    if (isset($filters['featured']) && $filters['featured']) {
        $products = array_filter($products, fn($p) => $p['isFeatured'] ?? false);
    }
    
    if (isset($filters['category'])) {
        $products = array_filter($products, fn($p) => $p['category'] === $filters['category']);
    }
    
    if (isset($filters['sale'])) {
        $products = array_filter($products, fn($p) => $p['isSale'] ?? false);
    }
    
    if (isset($filters['limit'])) {
        $products = array_slice($products, 0, $filters['limit']);
    }
    
    return array_values($products);
}

function getProductById($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) return $product;
    }
    return null;
}

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Incluir helpers
require_once BASE_PATH . 'helpers/render.php';
?>

