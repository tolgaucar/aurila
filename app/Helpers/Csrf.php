<?php
/**
 * CSRF Protection Helper
 */
class Csrf
{
    private const TOKEN_NAME = 'csrf_token';
    
    public static function init(): void
    {
        if (!isset($_SESSION[self::TOKEN_NAME])) {
            $_SESSION[self::TOKEN_NAME] = self::generateToken();
        }
    }
    
    public static function token(): string
    {
        return $_SESSION[self::TOKEN_NAME] ?? '';
    }
    
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::TOKEN_NAME . '" value="' . htmlspecialchars(self::token()) . '">';
    }
    
    public static function verify(): bool
    {
        $token = $_POST[self::TOKEN_NAME] ?? '';
        return hash_equals($_SESSION[self::TOKEN_NAME] ?? '', $token);
    }
    
    public static function requireValid(): void
    {
        if (!self::verify()) {
            http_response_code(403);
            die('CSRF token mismatch');
        }
    }
    
    private static function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }
    
    public static function refresh(): void
    {
        $_SESSION[self::TOKEN_NAME] = self::generateToken();
    }
}