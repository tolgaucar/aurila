<?php
/**
 * Environment Configuration Helper
 */
class Env
{
    private static array $vars = [];
    
    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            [$name, $value] = explode('=', $line, 2);
            self::$vars[trim($name)] = trim($value);
        }
    }
    
    public static function get(string $key, string $default = ''): string
    {
        return self::$vars[$key] ?? $default;
    }
    
    public static function set(string $key, string $value): void
    {
        self::$vars[$key] = $value;
    }
}