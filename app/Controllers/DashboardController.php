<?php
/**
 * Dashboard Controller
 */
require_once __DIR__ . '/../Helpers/View.php';
require_once __DIR__ . '/../Helpers/Auth.php';
require_once __DIR__ . '/../Models/Content.php';
require_once __DIR__ . '/../Models/Job.php';
require_once __DIR__ . '/../Models/Workspace.php';
require_once __DIR__ . '/../Models/Billing.php';

class DashboardController
{
    public function index(): void
    {
        Auth::requireAuth();
        
        $user = Auth::user();
        $workspaceId = Auth::workspaceId();
        
        // If no workspace selected, show workspace selector
        if (!$workspaceId) {
            $this->showWorkspaceSelector();
            return;
        }
        
        // Get dashboard data
        $recentContent = Content::getRecentByWorkspace($workspaceId, 5);
        $topContent = Content::getTopPerforming($workspaceId, 5);
        $recentJobs = Job::getByWorkspace($workspaceId, 10);
        $workspaceStats = Workspace::getStats($workspaceId);
        $billingInfo = Billing::getAccount($workspaceId);
        $usageStats = Billing::getUsageStats($workspaceId);
        
        // Calculate quick stats
        $stats = [
            'total_content' => $workspaceStats['content']['total_content'] ?? 0,
            'published_content' => $workspaceStats['content']['published_content'] ?? 0,
            'avg_score' => round($workspaceStats['content']['avg_score'] ?? 0),
            'pending_jobs' => $workspaceStats['jobs']['pending_jobs'] ?? 0,
            'credits_remaining' => $billingInfo['credits_remaining'] ?? 0,
            'plan' => $billingInfo['plan'] ?? 'free'
        ];
        
        View::render('dashboard/index', [
            'title' => 'Dashboard - Aurila.io',
            'user' => $user,
            'stats' => $stats,
            'recent_content' => $recentContent,
            'top_content' => $topContent,
            'recent_jobs' => $recentJobs,
            'usage_stats' => $usageStats
        ]);
    }
    
    private function showWorkspaceSelector(): void
    {
        $user = Auth::user();
        $workspaces = User::getWorkspaces($user['id']);
        
        if (empty($workspaces)) {
            // No workspaces, redirect to create one
            View::redirect('/register');
        }
        
        if (count($workspaces) === 1) {
            // Only one workspace, auto-select it
            Auth::setWorkspace($workspaces[0]['id']);
            View::redirect('/app');
        }
        
        // Multiple workspaces, show selector
        View::render('dashboard/workspace-selector', [
            'title' => 'Select Workspace - Aurila.io',
            'workspaces' => $workspaces
        ]);
    }
    
    public function selectWorkspace(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();
        
        $workspaceId = (int) ($_POST['workspace_id'] ?? 0);
        $userId = Auth::id();
        
        if (!User::hasWorkspaceAccess($userId, $workspaceId)) {
            View::redirect('/app');
        }
        
        Auth::setWorkspace($workspaceId);
        View::redirect('/app');
    }
    
    public function switchWorkspace(int $workspaceId): void
    {
        Auth::requireAuth();
        
        $userId = Auth::id();
        
        if (!User::hasWorkspaceAccess($userId, $workspaceId)) {
            View::json(['error' => 'Access denied'], 403);
        }
        
        Auth::setWorkspace($workspaceId);
        View::json(['success' => true]);
    }
}