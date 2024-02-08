<?php
/**
 * Job Model
 */
require_once __DIR__ . '/DB.php';

class Job
{
    public static function find(int $id): ?array
    {
        return DB::fetch('SELECT * FROM jobs WHERE id = ?', [$id]);
    }
    
    public static function create(array $data): int
    {
        $data['status'] = 'pending';
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if (isset($data['payload']) && is_array($data['payload'])) {
            $data['payload_json'] = json_encode($data['payload']);
            unset($data['payload']);
        }
        
        return DB::insert('jobs', $data);
    }
    
    public static function updateStatus(int $id, string $status, ?string $error = null): bool
    {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($error) {
            $data['error_text'] = $error;
        }
        
        return DB::update('jobs', $data, 'id = ?', [$id]) > 0;
    }
    
    public static function getPending(int $limit = 10): array
    {
        $jobs = DB::fetchAll(
            'SELECT * FROM jobs 
             WHERE status = "pending" 
             ORDER BY created_at ASC 
             LIMIT ?',
            [$limit]
        );
        
        return array_map([self::class, 'decodePayload'], $jobs);
    }
    
    public static function getByWorkspace(int $workspaceId, int $limit = 20): array
    {
        $jobs = DB::fetchAll(
            'SELECT * FROM jobs 
             WHERE workspace_id = ? 
             ORDER BY created_at DESC 
             LIMIT ?',
            [$workspaceId, $limit]
        );
        
        return array_map([self::class, 'decodePayload'], $jobs);
    }
    
    public static function getRunning(): array
    {
        $jobs = DB::fetchAll(
            'SELECT * FROM jobs 
             WHERE status = "running" 
             ORDER BY created_at ASC'
        );
        
        return array_map([self::class, 'decodePayload'], $jobs);
    }
    
    public static function getByType(string $type, int $limit = 50): array
    {
        $jobs = DB::fetchAll(
            'SELECT * FROM jobs 
             WHERE type = ? 
             ORDER BY created_at DESC 
             LIMIT ?',
            [$type, $limit]
        );
        
        return array_map([self::class, 'decodePayload'], $jobs);
    }
    
    public static function markAsRunning(int $id): bool
    {
        return self::updateStatus($id, 'running');
    }
    
    public static function markAsDone(int $id): bool
    {
        return self::updateStatus($id, 'done');
    }
    
    public static function markAsFailed(int $id, string $error): bool
    {
        return self::updateStatus($id, 'failed', $error);
    }
    
    public static function cleanup(int $daysOld = 30): int
    {
        return DB::delete(
            'jobs',
            'status IN ("done", "failed") AND created_at < ?',
            [date('Y-m-d H:i:s', strtotime("-{$daysOld} days"))]
        );
    }
    
    public static function getStats(int $workspaceId): array
    {
        return DB::fetch(
            'SELECT 
                COUNT(*) as total,
                COUNT(CASE WHEN status = "pending" THEN 1 END) as pending,
                COUNT(CASE WHEN status = "running" THEN 1 END) as running,
                COUNT(CASE WHEN status = "done" THEN 1 END) as done,
                COUNT(CASE WHEN status = "failed" THEN 1 END) as failed
             FROM jobs 
             WHERE workspace_id = ?',
            [$workspaceId]
        );
    }
    
    private static function decodePayload(array $job): array
    {
        if (!empty($job['payload_json'])) {
            $job['payload'] = json_decode($job['payload_json'], true);
        }
        return $job;
    }
    
    public static function createContentGeneration(int $workspaceId, array $params): int
    {
        return self::create([
            'workspace_id' => $workspaceId,
            'type' => 'generate',
            'payload' => $params
        ]);
    }
    
    public static function createContentOptimization(int $workspaceId, int $contentId, array $params): int
    {
        return self::create([
            'workspace_id' => $workspaceId,
            'type' => 'optimize',
            'payload' => array_merge($params, ['content_id' => $contentId])
        ]);
    }
    
    public static function createContentPublish(int $workspaceId, int $contentId, array $params): int
    {
        return self::create([
            'workspace_id' => $workspaceId,
            'type' => 'publish',
            'payload' => array_merge($params, ['content_id' => $contentId])
        ]);
    }
}