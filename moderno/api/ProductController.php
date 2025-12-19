<?php
// api/ProductController.php

require_once 'Controller.php';

class ProductController extends Controller {
    
    public function index() {
        $params = $_GET;
        
        // Filtros
        $filters = [
            'category' => $params['category'] ?? null,
            'search' => $params['search'] ?? null,
            'min_price' => $params['min_price'] ?? null,
            'max_price' => $params['max_price'] ?? null,
            'limit' => $params['limit'] ?? 20,
            'page' => $params['page'] ?? 1
        ];
        
        // Obter produtos (exemplo)
        $products = $this->getProducts($filters);
        
        $this->success([
            'products' => $products,
            'total' => count($products),
            'page' => (int)$filters['page'],
            'limit' => (int)$filters['limit'],
            'filters' => $filters
        ]);
    }
    
    public function show($id) {
        // Validar ID
        if (!is_numeric($id) || $id <= 0) {
            $this->error('ID inválido');
        }
        
        $product = $this->getProductById($id);
        
        if (!$product) {
            $this->error('Produto não encontrado', [], 404);
        }
        
        $this->success($product);
    }
    
    public function store() {
        $input = $this->getInput();
        
        // Validação
        $this->validate($input, [
            'name' => 'required|min:3|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|min:10',
            'category_id' => 'required|numeric'
        ]);
        
        // Criar produto
        $product = $this->createProduct($input);
        
        $this->success($product, 'Produto criado com sucesso', 201);
    }
    
    public function update($id) {
        $input = $this->getInput();
        
        // Validar ID
        if (!is_numeric($id) || $id <= 0) {
            $this->error('ID inválido');
        }
        
        // Atualizar produto
        $product = $this->updateProduct($id, $input);
        
        if (!$product) {
            $this->error('Produto não encontrado', [], 404);
        }
        
        $this->success($product, 'Produto atualizado com sucesso');
    }
    
    public function destroy($id) {
        // Validar ID
        if (!is_numeric($id) || $id <= 0) {
            $this->error('ID inválido');
        }
        
        // Excluir produto
        $deleted = $this->deleteProduct($id);
        
        if (!$deleted) {
            $this->error('Produto não encontrado', [], 404);
        }
        
        $this->success(null, 'Produto excluído com sucesso');
    }
    
    // Métodos auxiliares (substitua pela sua lógica real)
    private function getProducts($filters) {
        // Exemplo - substitua pela sua lógica de banco de dados
        return [
            [
                'id' => 1,
                'name' => 'Produto 1',
                'price' => 100,
                'category' => 'Eletrônicos'
            ],
            [
                'id' => 2,
                'name' => 'Produto 2',
                'price' => 200,
                'category' => 'Informática'
            ]
        ];
    }
    
    private function getProductById($id) {
        // Exemplo
        return [
            'id' => $id,
            'name' => "Produto {$id}",
            'price' => 100 * $id,
            'description' => "Descrição do produto {$id}",
            'category' => 'Eletrônicos',
            'created_at' => date('Y-m-d H:i:s')
        ];
    }
    
    private function createProduct($data) {
        // Exemplo
        $data['id'] = rand(1000, 9999);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $data;
    }
    
    private function updateProduct($id, $data) {
        // Exemplo
        $product = $this->getProductById($id);
        if (!$product) return null;
        
        return array_merge($product, $data, [
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    private function deleteProduct($id) {
        // Exemplo - retorna true se "excluiu"
        return true;
    }
}
?>