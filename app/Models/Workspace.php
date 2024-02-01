<?php
/**
 * Workspace Model
 */
require_once __DIR__ . '/DB.php';

class Workspace
{
    public static function find(int $id): ?array
    {
        return DB::fetch('SELECT * FROM workspaces WHERE id = ?', [$id]);
    }
    
    public static function findBySlug(string $slug): ?array
    {
        return DB::fetch('SELECT * FROM workspaces WHERE slug = ?', [$slug]);
    }
    
    public static function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        
        DB::beginTransaction();
        try {
            $workspaceId = DB::insert('workspaces', $data);
            
            // Create owner membership
            DB::insert('memberships', [
                'user_id' => $data['owner_user_id'],
                'workspace_id' => $workspaceId,
                'role' => 'owner'
            ]);
            
            // Create billing account
            DB::insert('billing_accounts', [
                'workspace_id' => $workspaceId,
                'plan' => 'free',
                'credits_remaining' => 10,
                'renew_at' => date('Y-m-d', strtotime('+1 month')),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            DB::commit();
            return $workspaceId;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
    
    public static function update(int $id, array $data): bool
    {
        return DB::update('workspaces', $data, 'id = ?', [$id]) > 0;
    }
    
    public static function getMembers(int $workspaceId): array
    {
        return DB::fetchAll(
            'SELECT u.id, u.name, u.email, m.role, m.created_at as joined_at
             FROM users u
             JOIN memberships m ON u.id = m.user_id
             WHERE m.workspace_id = ?
             ORDER BY m.created_at ASC',
            [$workspaceId]
        );
    }
    
    public static function addMember(int $workspaceId, int $userId, string $role): bool
    {
        try {
            DB::insert('memberships', [
                'user_id' => $userId,
                'workspace_id' => $workspaceId,
                'role' => $role
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function removeMember(int $workspaceId, int $userId): bool
    {
        return DB::delete('memberships', 'workspace_id = ? AND user_id = ?', [$workspaceId, $userId]) > 0;
    }
    
    public static function updateMemberRole(int $workspaceId, int $userId, string $role): bool
    {
        return DB::update('memberships', ['role' => $role], 'workspace_id = ? AND user_id = ?', [$workspaceId, $userId]) > 0;
    }
    
    public static function getStats(int $workspaceId): array
    {
        $stats = [];
        
        // Content stats
        $contentStats = DB::fetch(
            'SELECT 
                COUNT(*) as total_content,
                COUNT(CASE WHEN status = "published" THEN 1 END) as published_content,
                AVG(score) as avg_score
             FROM contents 
             WHERE workspace_id = ?',
            [$workspaceId]
        );
        
        $stats['content'] = $contentStats;
        
        // Job stats
        $jobStats = DB::fetch(
            'SELECT 
                COUNT(*) as total_jobs,
                COUNT(CASE WHEN status = "pending" THEN 1 END) as pending_jobs,
                COUNT(CASE WHEN status = "running" THEN 1 END) as running_jobs
             FROM jobs 
             WHERE workspace_id = ?',
            [$workspaceId]
        );
        
        $stats['jobs'] = $jobStats;
        
        // Billing stats
        $billing = DB::fetch(
            'SELECT plan, credits_remaining, renew_at 
             FROM billing_accounts 
             WHERE workspace_id = ?',
            [$workspaceId]
        );
        
        $stats['billing'] = $billing;
        
        return $stats;
    }
    
    public static function generateSlug(string $name): string
    {
        $slug = Validator::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        
        while (self::findBySlug($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}