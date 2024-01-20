<?php
/**
 * Authentication Helper
 */
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }
    
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        
        require_once __DIR__ . '/../Models/User.php';
        return User::find($_SESSION['user_id']);
    }
    
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function login(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['workspace_id'] = $user['workspace_id'] ?? null;
    }
    
    public static function logout(): void
    {
        session_destroy();
    }
    
    public static function workspaceId(): ?int
    {
        return $_SESSION['workspace_id'] ?? null;
    }
    
    public static function setWorkspace(int $workspaceId): void
    {
        $_SESSION['workspace_id'] = $workspaceId;
    }
    
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }
    
    public static function requireWorkspace(): void
    {
        self::requireAuth();
        if (!self::workspaceId()) {
            header('Location: /app');
            exit;
        }
    }
    
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}