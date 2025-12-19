<?php
// utils/Cache.php

class Cache {
    private static $dir = __DIR__ . '/../cache/';
    private static $enabled = true;
    
    public static function init() {
        if (!is_dir(self::$dir)) {
            mkdir(self::$dir, 0755, true);
        }
        
        // Verificar se o cache está habilitado
        self::$enabled = defined('CACHE_ENABLED') ? CACHE_ENABLED : true;
    }
    
    public static function get($key, $default = null) {
        if (!self::$enabled) {
            return $default;
        }
        
        $file = self::$dir . md5($key) . '.cache';
        
        if (!file_exists($file)) {
            return $default;
        }
        
        $data = unserialize(file_get_contents($file));
        
        if (!isset($data['expires']) || $data['expires'] < time()) {
            unlink($file);
            return $default;
        }
        
        return $data['value'];
    }
    
    public static function set($key, $value, $ttl = 3600) {
        if (!self::$enabled) {
            return;
        }
        
        self::init();
        
        $file = self::$dir . md5($key) . '.cache';
        
        $data = [
            'value' => $value,
            'expires' => time() + $ttl,
            'created_at' => time()
        ];
        
        file_put_contents($file, serialize($data));
    }
    
    public static function has($key) {
        if (!self::$enabled) {
            return false;
        }
        
        $file = self::$dir . md5($key) . '.cache';
        
        if (!file_exists($file)) {
            return false;
        }
        
        $data = unserialize(file_get_contents($file));
        return isset($data['expires']) && $data['expires'] >= time();
    }
    
    public static function forget($key) {
        $file = self::$dir . md5($key) . '.cache';
        
        if (file_exists($file)) {
            unlink($file);
        }
    }
    
    public static function clear() {
        $files = glob(self::$dir . '*.cache');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    
    public static function clearOld() {
        $files = glob(self::$dir . '*.cache');
        
        foreach ($files as $file) {
            $data = unserialize(file_get_contents($file));
            if (isset($data['expires']) && $data['expires'] < time()) {
                unlink($file);
            }
        }
    }
}

// Inicializar cache
Cache::init();
?>