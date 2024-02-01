<?php
/**
 * Content Model
 */
require_once __DIR__ . '/DB.php';

class Content
{
    public static function find(int $id): ?array
    {
        return DB::fetch('SELECT * FROM contents WHERE id = ?', [$id]);
    }
    
    public static function findByWorkspace(int $workspaceId, int $limit = 20, int $offset = 0): array
    {
        return DB::fetchAll(
            'SELECT * FROM contents 
             WHERE workspace_id = ? 
             ORDER BY created_at DESC 
             LIMIT ? OFFSET ?',
            [$workspaceId, $limit, $offset]
        );
    }
    
    public static function findBySlug(int $workspaceId, string $slug): ?array
    {
        return DB::fetch(
            'SELECT * FROM contents WHERE workspace_id = ? AND slug = ?',
            [$workspaceId, $slug]
        );
    }
    
    public static function create(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if (empty($data['slug'])) {
            $data['slug'] = self::generateSlug($data['workspace_id'], $data['title']);
        }
        
        return DB::insert('contents', $data);
    }
    
    public static function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return DB::update('contents', $data, 'id = ?', [$id]) > 0;
    }
    
    public static function delete(int $id): bool
    {
        return DB::delete('contents', 'id = ?', [$id]) > 0;
    }
    
    public static function updateStatus(int $id, string $status): bool
    {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        
        if ($status === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        return DB::update('contents', $data, 'id = ?', [$id]) > 0;
    }
    
    public static function updateScore(int $id, int $score): bool
    {
        return DB::update('contents', ['score' => $score], 'id = ?', [$id]) > 0;
    }
    
    public static function getByStatus(int $workspaceId, string $status): array
    {
        return DB::fetchAll(
            'SELECT * FROM contents 
             WHERE workspace_id = ? AND status = ? 
             ORDER BY created_at DESC',
            [$workspaceId, $status]
        );
    }
    
    public static function getScheduled(): array
    {
        return DB::fetchAll(
            'SELECT * FROM contents 
             WHERE status = "scheduled" AND scheduled_at <= NOW() 
             ORDER BY scheduled_at ASC'
        );
    }
    
    public static function search(int $workspaceId, string $query): array
    {
        $searchTerm = '%' . $query . '%';
        return DB::fetchAll(
            'SELECT * FROM contents 
             WHERE workspace_id = ? AND (
                title LIKE ? OR 
                markdown LIKE ? OR 
                primary_keyword LIKE ?
             )
             ORDER BY created_at DESC',
            [$workspaceId, $searchTerm, $searchTerm, $searchTerm]
        );
    }
    
    public static function getRecentByWorkspace(int $workspaceId, int $limit = 5): array
    {
        return DB::fetchAll(
            'SELECT id, title, status, score, created_at 
             FROM contents 
             WHERE workspace_id = ? 
             ORDER BY created_at DESC 
             LIMIT ?',
            [$workspaceId, $limit]
        );
    }
    
    public static function getTopPerforming(int $workspaceId, int $limit = 5): array
    {
        return DB::fetchAll(
            'SELECT id, title, score, status, created_at 
             FROM contents 
             WHERE workspace_id = ? AND score IS NOT NULL 
             ORDER BY score DESC 
             LIMIT ?',
            [$workspaceId, $limit]
        );
    }
    
    public static function generateSlug(int $workspaceId, string $title): string
    {
        $slug = Validator::slug($title);
        $originalSlug = $slug;
        $counter = 1;
        
        while (self::findBySlug($workspaceId, $slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    public static function getWordCount(string $markdown): int
    {
        $text = strip_tags(self::markdownToHtml($markdown));
        return str_word_count($text);
    }
    
    public static function getReadingTime(string $markdown): int
    {
        $wordCount = self::getWordCount($markdown);
        return max(1, ceil($wordCount / 200)); // 200 words per minute
    }
    
    public static function markdownToHtml(string $markdown): string
    {
        // Basic markdown to HTML conversion
        $html = $markdown;
        
        // Headers
        $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);
        
        // Bold and italic
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
        
        // Links
        $html = preg_replace('/\[([^\]]+)\]\(([^\)]+)\)/', '<a href="$2">$1</a>', $html);
        
        // Line breaks
        $html = nl2br($html);
        
        return $html;
    }
}