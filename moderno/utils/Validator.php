<?php
// utils/Validator.php

class Validator {
    private $data = [];
    private $rules = [];
    private $errors = [];
    private $customMessages = [];
    
    public function __construct($data) {
        $this->data = $data;
    }
    
    public function rules($rules) {
        $this->rules = $rules;
        return $this;
    }
    
    public function messages($messages) {
        $this->customMessages = $messages;
        return $this;
    }
    
    public function validate() {
        foreach ($this->rules as $field => $fieldRules) {
            $rules = is_array($fieldRules) ? $fieldRules : explode('|', $fieldRules);
            
            foreach ($rules as $rule) {
                $this->validateRule($field, $rule);
            }
        }
        
        return empty($this->errors);
    }
    
    private function validateRule($field, $rule) {
        $value = $this->data[$field] ?? null;
        
        if ($rule === 'required') {
            if (empty($value) && $value !== '0') {
                $this->addError($field, 'required', "O campo {$field} é obrigatório");
            }
        }
        
        if (strpos($rule, 'min:') === 0) {
            $min = (int)substr($rule, 4);
            if (strlen(trim($value)) < $min) {
                $this->addError($field, 'min', "O campo {$field} deve ter no mínimo {$min} caracteres");
            }
        }
        
        if (strpos($rule, 'max:') === 0) {
            $max = (int)substr($rule, 4);
            if (strlen(trim($value)) > $max) {
                $this->addError($field, 'max', "O campo {$field} deve ter no máximo {$max} caracteres");
            }
        }
        
        if (strpos($rule, 'email') === 0) {
            if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->addError($field, 'email', "O campo {$field} deve ser um email válido");
            }
        }
        
        if (strpos($rule, 'numeric') === 0) {
            if (!empty($value) && !is_numeric($value)) {
                $this->addError($field, 'numeric', "O campo {$field} deve ser numérico");
            }
        }
        
        if (strpos($rule, 'integer') === 0) {
            if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
                $this->addError($field, 'integer', "O campo {$field} deve ser um número inteiro");
            }
        }
        
        if (strpos($rule, 'in:') === 0) {
            $options = explode(',', substr($rule, 3));
            if (!empty($value) && !in_array($value, $options)) {
                $optionsList = implode(', ', $options);
                $this->addError($field, 'in', "O campo {$field} deve ser um dos seguintes: {$optionsList}");
            }
        }
        
        if (strpos($rule, 'regex:') === 0) {
            $pattern = substr($rule, 6);
            if (!empty($value) && !preg_match($pattern, $value)) {
                $this->addError($field, 'regex', "O campo {$field} não está no formato correto");
            }
        }
        
        if (strpos($rule, 'same:') === 0) {
            $otherField = substr($rule, 5);
            $otherValue = $this->data[$otherField] ?? null;
            if ($value !== $otherValue) {
                $this->addError($field, 'same', "O campo {$field} deve ser igual ao campo {$otherField}");
            }
        }
    }
    
    private function addError($field, $rule, $defaultMessage) {
        $key = "{$field}.{$rule}";
        
        if (isset($this->customMessages[$key])) {
            $message = $this->customMessages[$key];
        } else {
            $message = $defaultMessage;
        }
        
        $this->errors[$field][] = $message;
    }
    
    public function errors() {
        return $this->errors;
    }
    
    public function first($field = null) {
        if ($field) {
            return $this->errors[$field][0] ?? null;
        }
        
        if (!empty($this->errors)) {
            $firstField = array_key_first($this->errors);
            return $this->errors[$firstField][0] ?? null;
        }
        
        return null;
    }
}
?>