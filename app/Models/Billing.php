<?php
/**
 * Billing Model
 */
require_once __DIR__ . '/DB.php';

class Billing
{
    public static function getAccount(int $workspaceId): ?array
    {
        return DB::fetch(
            'SELECT * FROM billing_accounts WHERE workspace_id = ?',
            [$workspaceId]
        );
    }
    
    public static function updateCredits(int $workspaceId, int $credits): bool
    {
        return DB::update(
            'billing_accounts',
            ['credits_remaining' => $credits],
            'workspace_id = ?',
            [$workspaceId]
        ) > 0;
    }
    
    public static function deductCredits(int $workspaceId, int $amount): bool
    {
        $account = self::getAccount($workspaceId);
        if (!$account || $account['credits_remaining'] < $amount) {
            return false;
        }
        
        return DB::query(
            'UPDATE billing_accounts SET credits_remaining = credits_remaining - ? WHERE workspace_id = ?',
            [$amount, $workspaceId]
        )->rowCount() > 0;
    }
    
    public static function addCredits(int $workspaceId, int $amount): bool
    {
        return DB::query(
            'UPDATE billing_accounts SET credits_remaining = credits_remaining + ? WHERE workspace_id = ?',
            [$amount, $workspaceId]
        )->rowCount() > 0;
    }
    
    public static function hasCredits(int $workspaceId, int $required = 1): bool
    {
        $account = self::getAccount($workspaceId);
        return $account && $account['credits_remaining'] >= $required;
    }
    
    public static function updatePlan(int $workspaceId, string $plan): bool
    {
        $planCredits = [
            'free' => 10,
            'starter' => 100,
            'pro' => 500
        ];
        
        $credits = $planCredits[$plan] ?? 10;
        
        return DB::update(
            'billing_accounts',
            [
                'plan' => $plan,
                'credits_remaining' => $credits,
                'renew_at' => date('Y-m-d', strtotime('+1 month'))
            ],
            'workspace_id = ?',
            [$workspaceId]
        ) > 0;
    }
    
    public static function getRenewalDate(int $workspaceId): ?string
    {
        $account = self::getAccount($workspaceId);
        return $account['renew_at'] ?? null;
    }
    
    public static function isExpired(int $workspaceId): bool
    {
        $renewalDate = self::getRenewalDate($workspaceId);
        return $renewalDate && strtotime($renewalDate) < time();
    }
    
    public static function getExpiringSoon(int $days = 7): array
    {
        return DB::fetchAll(
            'SELECT ba.*, w.name as workspace_name 
             FROM billing_accounts ba
             JOIN workspaces w ON ba.workspace_id = w.id
             WHERE ba.renew_at <= DATE_ADD(NOW(), INTERVAL ? DAY)
             AND ba.renew_at > NOW()',
            [$days]
        );
    }
    
    public static function getPlanLimits(string $plan): array
    {
        $limits = [
            'free' => [
                'credits_per_month' => 10,
                'max_content' => 50,
                'max_workspaces' => 1,
                'features' => ['basic_generation', 'basic_seo']
            ],
            'starter' => [
                'credits_per_month' => 100,
                'max_content' => 500,
                'max_workspaces' => 3,
                'features' => ['advanced_generation', 'seo_optimization', 'autoblog']
            ],
            'pro' => [
                'credits_per_month' => 500,
                'max_content' => -1, // unlimited
                'max_workspaces' => -1, // unlimited
                'features' => ['all_features', 'priority_support', 'custom_integrations']
            ]
        ];
        
        return $limits[$plan] ?? $limits['free'];
    }
    
    public static function canUseFeature(int $workspaceId, string $feature): bool
    {
        $account = self::getAccount($workspaceId);
        if (!$account) {
            return false;
        }
        
        $limits = self::getPlanLimits($account['plan']);
        return in_array($feature, $limits['features']) || in_array('all_features', $limits['features']);
    }
    
    public static function getUsageStats(int $workspaceId): array
    {
        $account = self::getAccount($workspaceId);
        if (!$account) {
            return [];
        }
        
        // Content count
        $contentCount = DB::fetch(
            'SELECT COUNT(*) as count FROM contents WHERE workspace_id = ?',
            [$workspaceId]
        )['count'];
        
        // Jobs this month
        $jobsThisMonth = DB::fetch(
            'SELECT COUNT(*) as count FROM jobs 
             WHERE workspace_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)',
            [$workspaceId]
        )['count'];
        
        $limits = self::getPlanLimits($account['plan']);
        
        return [
            'plan' => $account['plan'],
            'credits_remaining' => $account['credits_remaining'],
            'credits_per_month' => $limits['credits_per_month'],
            'content_count' => $contentCount,
            'max_content' => $limits['max_content'],
            'jobs_this_month' => $jobsThisMonth,
            'renew_at' => $account['renew_at']
        ];
    }
    
    public static function getCreditCost(string $jobType): int
    {
        $costs = [
            'generate' => 2,
            'optimize' => 1,
            'score' => 0, // free
            'publish' => 0, // free
            'youtube_to_blog' => 3
        ];
        
        return $costs[$jobType] ?? 1;
    }
}