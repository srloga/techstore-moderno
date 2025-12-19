<?php
// api/Controller.php

class Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    protected function success($data, $message = '', $status = 200) {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('c')
        ], $status);
    }
    
    protected function error($message, $errors = [], $status = 400) {
        $this->json([
            'success' => false,
            'error' => $message,
            'errors' => $errors,
            'timestamp' => date('c')
        ], $status);
    }
    
    protected function getInput() {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            parse_str($input, $data);
        }
        
        return $data ?? [];
    }
    
    protected function validate($data, $rules) {
        require_once __DIR__ . '/../utils/Validator.php';
        $validator = new Validator($data);
        $validator->rules($rules);
        
        if (!$validator->validate()) {
            $this->error('Validation failed', $validator->errors(), 422);
        }
    }
}
?>