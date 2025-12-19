<?php
// api/routes.php

require_once __DIR__ . '/../config/config.php';
require_once 'Router.php';
require_once 'Controller.php';
require_once 'ProductController.php';

// Criar router
$router = new Router();

// Rotas de Produtos
$router->get('/api/products', [new ProductController(), 'index']);
$router->get('/api/products/{id}', [new ProductController(), 'show']);
$router->post('/api/products', [new ProductController(), 'store']);
$router->put('/api/products/{id}', [new ProductController(), 'update']);
$router->delete('/api/products/{id}', [new ProductController(), 'destroy']);

// Rota de teste
$router->get('/api/test', function() {
    $router = new Router();
    $router->json([
        'message' => 'API funcionando!',
        'version' => '1.0.0',
        'timestamp' => date('c')
    ]);
});

// Rota não encontrada (fallback)
$router->get('.*', function() {
    $router = new Router();
    $router->json(['error' => 'Route not found'], 404);
});

// Executar rotas
$router->dispatch();
?>