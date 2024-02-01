<div class="dashboard-container">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600 mt-1">Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Quick Actions -->
                <div class="hidden md:flex items-center space-x-2">
                    <a href="<?= View::url('/content/new') ?>" class="btn btn-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New Content
                    </a>
                    <button class="btn btn-secondary" onclick="showWorkspaceSelector()">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        Switch Workspace
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Content -->
        <div class="stats-card">
            <div class="flex items-center">
                <div class="stats-icon bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Content</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_content']) ?></p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-green-600 font-medium">+<?= $stats['content_this_month'] ?></span>
                    <span class="text-gray-500 ml-1">this month</span>
                </div>
            </div>
        </div>

        <!-- Published Content -->
        <div class="stats-card">
            <div class="flex items-center">
                <div class="stats-icon bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Published</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['published_content']) ?></p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-blue-600 font-medium"><?= round(($stats['published_content'] / max($stats['total_content'], 1)) * 100) ?>%</span>
                    <span class="text-gray-500 ml-1">of total</span>
                </div>
            </div>
        </div>

        <!-- Active Jobs -->
        <div class="stats-card">
            <div class="flex items-center">
                <div class="stats-icon bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Jobs</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['active_jobs']) ?></p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-orange-600 font-medium"><?= $stats['jobs_this_month'] ?></span>
                    <span class="text-gray-500 ml-1">this month</span>
                </div>
            </div>
        </div>

        <!-- Credits Remaining -->
        <div class="stats-card">
            <div class="flex items-center">
                <div class="stats-icon bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Credits</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($billing['credits']) ?></p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm">
                    <span class="text-indigo-600 font-medium"><?= ucfirst($billing['plan']) ?></span>
                    <span class="text-gray-500 ml-1">plan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Content -->
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Content</h3>
                    <a href="<?= View::url('/content') ?>" class="text-sm text-primary hover:text-primary-dark">
                        View all
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recent_content)): ?>
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No content yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first piece of content.</p>
                            <div class="mt-6">
                                <a href="<?= View::url('/content/new') ?>" class="btn btn-primary">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Create Content
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($recent_content as $content): ?>
                                <div class="p-6 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-shrink-0">
                                                    <span class="status-badge status-<?= $content['status'] ?>">
                                                        <?= ucfirst($content['status']) ?>
                                                    </span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                                        <a href="<?= View::url('/content/edit/' . $content['id']) ?>" class="hover:text-primary">
                                                            <?= htmlspecialchars($content['title']) ?>
                                                        </a>
                                                    </h4>
                                                    <p class="text-sm text-gray-500 truncate">
                                                        <?= htmlspecialchars(substr($content['meta_description'] ?: 'No description', 0, 100)) ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="mt-2 flex items-center text-xs text-gray-500 space-x-4">
                                                <span><?= number_format($content['word_count']) ?> words</span>
                                                <span><?= $content['reading_time'] ?> min read</span>
                                                <?php if ($content['seo_score']): ?>
                                                    <span class="flex items-center">
                                                        <span class="w-2 h-2 rounded-full mr-1 <?= $content['seo_score'] >= 80 ? 'bg-green-400' : ($content['seo_score'] >= 60 ? 'bg-yellow-400' : 'bg-red-400') ?>"></span>
                                                        SEO: <?= $content['seo_score'] ?>%
                                                    </span>
                                                <?php endif; ?>
                                                <span><?= date('M j, Y', strtotime($content['updated_at'])) ?></span>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <a href="<?= View::url('/content/edit/' . $content['id']) ?>" class="btn btn-sm btn-secondary">
                                                Edit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body space-y-3">
                    <a href="<?= View::url('/content/new') ?>" class="btn btn-primary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Create New Content
                    </a>
                    <a href="<?= View::url('/content') ?>" class="btn btn-secondary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        View All Content
                    </a>
                    <a href="<?= View::url('/jobs') ?>" class="btn btn-secondary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        View Jobs
                    </a>
                </div>
            </div>

            <!-- Recent Jobs -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Jobs</h3>
                    <a href="<?= View::url('/jobs') ?>" class="text-sm text-primary hover:text-primary-dark">
                        View all
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recent_jobs)): ?>
                        <div class="text-center py-8">
                            <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No recent jobs</p>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($recent_jobs as $job): ?>
                                <div class="p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                <?= ucfirst(str_replace('_', ' ', $job['type'])) ?>
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                <?= date('M j, H:i', strtotime($job['created_at'])) ?>
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="status-badge status-<?= $job['status'] ?>">
                                                <?= ucfirst($job['status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Billing Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Billing & Usage</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <!-- Current Plan -->
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Current Plan</span>
                            <span class="text-sm font-medium text-gray-900"><?= ucfirst($billing['plan']) ?></span>
                        </div>
                        
                        <!-- Credits -->
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Credits</span>
                            <span class="text-sm font-medium text-gray-900"><?= number_format($billing['credits']) ?></span>
                        </div>
                        
                        <!-- Usage This Month -->
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Usage This Month</span>
                            <span class="text-sm font-medium text-gray-900"><?= $usage['jobs_this_month'] ?> jobs</span>
                        </div>
                        
                        <!-- Renewal Date -->
                        <?php if ($billing['plan'] !== 'free'): ?>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Renews</span>
                                <span class="text-sm font-medium text-gray-900">
                                    <?= date('M j, Y', strtotime($billing['renewal_date'])) ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Upgrade Button -->
                        <?php if ($billing['plan'] === 'free'): ?>
                            <div class="pt-2">
                                <a href="<?= View::url('/billing/upgrade') ?>" class="btn btn-primary w-full justify-center text-sm">
                                    Upgrade Plan
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top Performing Content -->
            <?php if (!empty($top_content)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Performing</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($top_content as $content): ?>
                                <div class="p-4">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        <a href="<?= View::url('/content/edit/' . $content['id']) ?>" class="hover:text-primary">
                                            <?= htmlspecialchars($content['title']) ?>
                                        </a>
                                    </h4>
                                    <div class="mt-1 flex items-center text-xs text-gray-500 space-x-2">
                                        <?php if ($content['seo_score']): ?>
                                            <span class="flex items-center">
                                                <span class="w-2 h-2 rounded-full mr-1 <?= $content['seo_score'] >= 80 ? 'bg-green-400' : ($content['seo_score'] >= 60 ? 'bg-yellow-400' : 'bg-red-400') ?>"></span>
                                                SEO: <?= $content['seo_score'] ?>%
                                            </span>
                                        <?php endif; ?>
                                        <span><?= number_format($content['word_count']) ?> words</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Workspace Selector Modal -->
<div id="workspaceModal" class="modal" style="display: none;">
    <div class="modal-content max-w-md">
        <div class="modal-header">
            <h3 class="modal-title">Select Workspace</h3>
            <button type="button" class="modal-close" onclick="hideWorkspaceSelector()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="space-y-3">
                <?php if (!empty($user_workspaces)): ?>
                    <?php foreach ($user_workspaces as $ws): ?>
                        <div class="workspace-option <?= $ws['id'] == $workspace['id'] ? 'active' : '' ?>" 
                             onclick="switchWorkspace(<?= $ws['id'] ?>)">
                            <div class="flex items-center justify-between p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($ws['name'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900"><?= htmlspecialchars($ws['name']) ?></h4>
                                        <p class="text-sm text-gray-500"><?= ucfirst($ws['role']) ?></p>
                                    </div>
                                </div>
                                <?php if ($ws['id'] == $workspace['id']): ?>
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="mt-6 pt-4 border-t">
                <a href="<?= View::url('/workspaces/new') ?>" class="btn btn-primary w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create New Workspace
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-container {
    padding: 2rem;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.stats-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    border: 1px solid #f3f4f6;
}

.stats-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.workspace-option.active {
    background-color: #f0f9ff;
    border-color: #0ea5e9;
}

.workspace-option.active .border {
    border-color: #0ea5e9;
}

@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .dashboard-header h1 {
        font-size: 1.5rem;
    }
}
</style>

<script>
function showWorkspaceSelector() {
    document.getElementById('workspaceModal').style.display = 'flex';
}

function hideWorkspaceSelector() {
    document.getElementById('workspaceModal').style.display = 'none';
}

function switchWorkspace(workspaceId) {
    // Show loading state
    const modal = document.getElementById('workspaceModal');
    const originalContent = modal.innerHTML;
    
    modal.innerHTML = `
        <div class="modal-content max-w-md">
            <div class="modal-body text-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mx-auto"></div>
                <p class="mt-4 text-gray-600">Switching workspace...</p>
            </div>
        </div>
    `;
    
    // Make the switch request
    fetch('<?= View::url('/dashboard/switch-workspace') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ workspace_id: workspaceId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            // Restore original content and show error
            modal.innerHTML = originalContent;
            AurilaApp.notifications.show('Error switching workspace: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        // Restore original content and show error
        modal.innerHTML = originalContent;
        AurilaApp.notifications.show('Error switching workspace', 'error');
        console.error('Error:', error);
    });
}

// Close modal when clicking outside
document.getElementById('workspaceModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideWorkspaceSelector();
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Escape key to close modal
    if (e.key === 'Escape') {
        hideWorkspaceSelector();
    }
    
    // Ctrl/Cmd + N for new content
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '<?= View::url('/content/new') ?>';
    }
    
    // Ctrl/Cmd + Shift + W for workspace selector
    if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'W') {
        e.preventDefault();
        showWorkspaceSelector();
    }
});
</script>