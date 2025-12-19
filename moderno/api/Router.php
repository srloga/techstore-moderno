<?php
// api/Router.php

class Router {
    private $routes = [];
    private $middlewares = [];
    
    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }
    
    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }
    
    public function put($path, $handler) {
        $this->addRoute('PUT', $path, $handler);
    }
    
    public function delete($path, $handler) {
        $this->addRoute('DELETE', $path, $handler);
    }
    
    public function middleware($middlewares) {
        if (is_array($middlewares)) {
            $this->middlewares = array_merge($this->middlewares, $middlewares);
        } else {
            $this->middlewares[] = $middlewares;
        }
        return $this;
    }
    
    private function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middlewares' => $this->middlewares
        ];
        
        // Reset middlewares para a próxima rota
        $this->middlewares = [];
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remover a base da URL se necessário
        $basePath = str_replace('/api', '', dirname($_SERVER['SCRIPT_NAME']));
        $path = str_replace($basePath, '', $path);
        
        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['path']);
            
            if ($route['method'] === $method && preg_match($pattern, $path, $matches)) {
                array_shift($matches); // Remove full match
                
                // Executar middlewares
                $request = [
                    'method' => $method,
                    'path' => $path,
                    'params' => $matches,
                    'query' => $_GET,
                    'body' => $this->getRequestBody(),
                    'headers' => getallheaders()
                ];
                
                $this->runMiddlewares($route['middlewares'], $request, function() use ($route, $matches) {
                    // Executar handler
                    if (is_callable($route['handler'])) {
                        call_user_func_array($route['handler'], $matches);
                    } elseif (is_array($route['handler']) && count($route['handler']) === 2) {
                        $controller = new $route['handler'][0]();
                        $method = $route['handler'][1];
                        call_user_func_array([$controller, $method], $matches);
                    }
                });
                
                return;
            }
        }
        
        // Rota não encontrada
        http_response_code(404);
        $this->json(['error' => 'Route not found']);
    }
    
    private function convertToRegex($path) {
        // Substitui {param} por regex
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
    
    private function runMiddlewares($middlewares, $request, $next) {
        if (empty($middlewares)) {
            $next();
            return;
        }
        
        $middleware = array_shift($middlewares);
        
        if ($middleware instanceof Middleware) {
            $middleware->handle($request, function() use ($middlewares, $request, $next) {
                $this->runMiddlewares($middlewares, $request, $next);
            });
        } elseif (is_callable($middleware)) {
            $middleware($request, function() use ($middlewares, $request, $next) {
                $this->runMiddlewares($middlewares, $request, $next);
            });
        }
    }
    
    private function getRequestBody() {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            parse_str($input, $data);
        }
        
        return $data ?? [];
    }
    
    public function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
?>