<?php
/**
 * User Model
 */
require_once __DIR__ . '/DB.php';

class User
{
    public static function find(int $id): ?array
    {
        return DB::fetch('SELECT * FROM users WHERE id = ?', [$id]);
    }
    
    public static function findByEmail(string $email): ?array
    {
        return DB::fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }
    
    public static function create(array $data): int
    {
        $data['password_hash'] = Auth::hashPassword($data['password']);
        unset($data['password']);
        $data['created_at'] = date('Y-m-d H:i:s');
        
        return DB::insert('users', $data);
    }
    
    public static function update(int $id, array $data): bool
    {
        if (isset($data['password'])) {
            $data['password_hash'] = Auth::hashPassword($data['password']);
            unset($data['password']);
        }
        
        return DB::update('users', $data, 'id = ?', [$id]) > 0;
    }
    
    public static function getWorkspaces(int $userId): array
    {
        return DB::fetchAll(
            'SELECT w.*, m.role 
             FROM workspaces w 
             JOIN memberships m ON w.id = m.workspace_id 
             WHERE m.user_id = ? 
             ORDER BY w.created_at DESC',
            [$userId]
        );
    }
    
    public static function hasWorkspaceAccess(int $userId, int $workspaceId): bool
    {
        $membership = DB::fetch(
            'SELECT id FROM memberships WHERE user_id = ? AND workspace_id = ?',
            [$userId, $workspaceId]
        );
        
        return $membership !== null;
    }
    
    public static function getWorkspaceRole(int $userId, int $workspaceId): ?string
    {
        $membership = DB::fetch(
            'SELECT role FROM memberships WHERE user_id = ? AND workspace_id = ?',
            [$userId, $workspaceId]
        );
        
        return $membership['role'] ?? null;
    }
    
    public static function canPerformAction(int $userId, int $workspaceId, string $action): bool
    {
        $role = self::getWorkspaceRole($userId, $workspaceId);
        
        if (!$role) {
            return false;
        }
        
        $permissions = [
            'owner' => ['create', 'edit', 'delete', 'publish', 'manage_users', 'manage_billing'],
            'admin' => ['create', 'edit', 'delete', 'publish', 'manage_users'],
            'editor' => ['create', 'edit', 'delete', 'publish'],
            'writer' => ['create', 'edit'],
            'viewer' => []
        ];
        
        return in_array($action, $permissions[$role] ?? []);
    }
}