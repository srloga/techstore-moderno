<?php
// ==================================================
// 19. test.php
// ==================================================
require_once __DIR__ . '/config/config.php';

$testProducts = getProducts(['limit' => 3]);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧪 Teste do Sistema</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .test-box {
            background: #e3f2fd;
            border: 2px solid #2196f3;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 2rem auto;
            max-width: 800px;
        }
        .test-success { background: #e8f5e9; border-color: #4caf50; }
        .test-error { background: #ffebee; border-color: #f44336; }
    </style>
</head>
<body>
    <div class="container" style="padding: 2rem 1rem;">
        <h1 style="text-align: center;">🧪 Teste do Sistema</h1>
        
        <div class="test-box test-success">
            <h2>✅ Status dos Arquivos</h2>
            <ul>
                <li>config.php: <?= file_exists(BASE_PATH.'config/config.php') ? '✅' : '❌' ?></li>
                <li>Component.php: <?= file_exists(BASE_PATH.'components/Component.php') ? '✅' : '❌' ?></li>
                <li>Hero.php: <?= file_exists(BASE_PATH.'components/Hero.php') ? '✅' : '❌' ?></li>
                <li>render.php: <?= file_exists(BASE_PATH.'helpers/render.php') ? '✅' : '❌' ?></li>
                <li>Products: <?= count($testProducts) ?> encontrados</li>
            </ul>
        </div>
    </div>

    <?php
    echo hero([
        'title' => '🎉 Sistema <span class="highlight">Funcionando!</span>',
        'subtitle' => 'Todos os componentes estão operacionais'
    ]);
    
    echo section([
        'title' => 'Produtos de Teste',
        'content' => productGrid($testProducts, 3)
    ]);
    ?>
    
    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>
