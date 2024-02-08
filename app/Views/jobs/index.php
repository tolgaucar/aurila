<div class="jobs-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Jobs</h1>
                <p class="text-gray-600 mt-1">Monitor your content generation and optimization tasks</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="refreshJobs()" class="btn btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Refresh
                </button>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                        </svg>
                        Filter
                    </button>
                    <div class="dropdown-menu">
                        <a href="?status=all" class="dropdown-item <?= !isset($_GET['status']) || $_GET['status'] === 'all' ? 'active' : '' ?>">All Jobs</a>
                        <a href="?status=pending" class="dropdown-item <?= isset($_GET['status']) && $_GET['status'] === 'pending' ? 'active' : '' ?>">Pending</a>
                        <a href="?status=processing" class="dropdown-item <?= isset($_GET['status']) && $_GET['status'] === 'processing' ? 'active' : '' ?>">Processing</a>
                        <a href="?status=completed" class="dropdown-item <?= isset($_GET['status']) && $_GET['status'] === 'completed' ? 'active' : '' ?>">Completed</a>
                        <a href="?status=failed" class="dropdown-item <?= isset($_GET['status']) && $_GET['status'] === 'failed' ? 'active' : '' ?>">Failed</a>
                        <div class="dropdown-divider"></div>
                        <a href="?type=generation" class="dropdown-item <?= isset($_GET['type']) && $_GET['type'] === 'generation' ? 'active' : '' ?>">Content Generation</a>
                        <a href="?type=optimization" class="dropdown-item <?= isset($_GET['type']) && $_GET['type'] === 'optimization' ? 'active' : '' ?>">Optimization</a>
                        <a href="?type=publishing" class="dropdown-item <?= isset($_GET['type']) && $_GET['type'] === 'publishing' ? 'active' : '' ?>">Publishing</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stats-card">
            <div class="stats-icon bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $stats['pending'] ?></div>
                <div class="stats-label">Pending</div>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-icon bg-yellow-100 text-yellow-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $stats['processing'] ?></div>
                <div class="stats-label">Processing</div>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-icon bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $stats['completed'] ?></div>
                <div class="stats-label">Completed</div>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-icon bg-red-100 text-red-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $stats['failed'] ?></div>
                <div class="stats-label">Failed</div>
            </div>
        </div>
    </div>

    <!-- Jobs List -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Jobs</h3>
        </div>
        <div class="card-body p-0">
            <?php if (empty($jobs)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="empty-state-title">No jobs found</h3>
                    <p class="empty-state-description">
                        <?php if (isset($_GET['status']) && $_GET['status'] !== 'all'): ?>
                            No jobs with status "<?= htmlspecialchars($_GET['status']) ?>" found.
                        <?php else: ?>
                            You haven't created any content generation jobs yet.
                        <?php endif; ?>
                    </p>
                    <div class="empty-state-action">
                        <a href="<?= View::url('/content/new') ?>" class="btn btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Create New Content
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="jobs-list">
                    <?php foreach ($jobs as $job): ?>
                        <div class="job-item" data-job-id="<?= $job['id'] ?>">
                            <div class="job-content">
                                <div class="job-header">
                                    <div class="job-info">
                                        <div class="job-title">
                                            <?= htmlspecialchars($job['title']) ?>
                                        </div>
                                        <div class="job-meta">
                                            <span class="job-type-badge job-type-<?= $job['type'] ?>">
                                                <?= ucfirst(str_replace('_', ' ', $job['type'])) ?>
                                            </span>
                                            <span class="job-meta-item">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <?= date('M j, Y \a\t H:i', strtotime($job['created_at'])) ?>
                                            </span>
                                            <?php if ($job['estimated_credits']): ?>
                                                <span class="job-meta-item">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                                    </svg>
                                                    <?= $job['estimated_credits'] ?> credits
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="job-status">
                                        <span class="status-badge status-<?= $job['status'] ?>">
                                            <?= ucfirst($job['status']) ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if ($job['description']): ?>
                                    <div class="job-description">
                                        <?= htmlspecialchars($job['description']) ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Progress Bar -->
                                <?php if ($job['status'] === 'processing'): ?>
                                    <div class="job-progress">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?= $job['progress'] ?? 0 ?>%"></div>
                                        </div>
                                        <span class="progress-text"><?= $job['progress'] ?? 0 ?>% complete</span>
                                    </div>
                                <?php endif; ?>

                                <!-- Error Message -->
                                <?php if ($job['status'] === 'failed' && $job['error_message']): ?>
                                    <div class="job-error">
                                        <div class="error-icon">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                            </svg>
                                        </div>
                                        <div class="error-message">
                                            <?= htmlspecialchars($job['error_message']) ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Success Message -->
                                <?php if ($job['status'] === 'completed' && $job['result']): ?>
                                    <div class="job-result">
                                        <div class="result-icon">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div class="result-message">
                                            Job completed successfully
                                            <?php if ($job['content_id']): ?>
                                                - <a href="<?= View::url('/content/edit/' . $job['content_id']) ?>" class="text-blue-600 hover:text-blue-800">View Content</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Job Actions -->
                                <div class="job-actions">
                                    <?php if ($job['status'] === 'pending' || $job['status'] === 'processing'): ?>
                                        <button onclick="cancelJob(<?= $job['id'] ?>)" class="job-action-btn text-red-600 hover:text-red-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Cancel
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($job['status'] === 'failed'): ?>
                                        <button onclick="retryJob(<?= $job['id'] ?>)" class="job-action-btn text-blue-600 hover:text-blue-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                            Retry
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($job['content_id']): ?>
                                        <a href="<?= View::url('/content/edit/' . $job['content_id']) ?>" class="job-action-btn text-green-600 hover:text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View Content
                                        </a>
                                    <?php endif; ?>
                                    
                                    <button onclick="deleteJob(<?= $job['id'] ?>)" class="job-action-btn text-gray-600 hover:text-gray-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="pagination-container">
            <nav class="pagination">
                <?php if ($pagination['current_page'] > 1): ?>
                    <a href="?page=<?= $pagination['current_page'] - 1 ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?>" class="pagination-btn">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Previous
                    </a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                    <a href="?page=<?= $i ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?>" class="pagination-btn <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                    <a href="?page=<?= $pagination['current_page'] + 1 ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?><?= isset($_GET['type']) ? '&type=' . $_GET['type'] : '' ?>" class="pagination-btn">
                        Next
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>
</div>

<style>
.jobs-container {
    padding: 2rem;
}

.page-header {
    margin-bottom: 2rem;
}

.stats-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    space-x: 1rem;
}

.stats-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
}

.stats-content {
    flex: 1;
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    color: #111827;
    line-height: 1;
}

.stats-label {
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.25rem;
}

.jobs-list {
    divide-y: 1px solid #e5e7eb;
}

.job-item {
    padding: 1.5rem;
    transition: background-color 0.2s;
}

.job-item:hover {
    background-color: #f9fafb;
}

.job-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.75rem;
}

.job-info {
    flex: 1;
}

.job-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.5rem;
}

.job-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.job-type-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.job-type-content_generation {
    background-color: #dbeafe;
    color: #1e40af;
}

.job-type-content_optimization {
    background-color: #fef3c7;
    color: #92400e;
}

.job-type-content_publishing {
    background-color: #d1fae5;
    color: #065f46;
}

.job-meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.875rem;
    color: #6b7280;
}

.job-description {
    color: #6b7280;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.job-progress {
    margin-bottom: 1rem;
}

.progress-bar {
    width: 100%;
    height: 0.5rem;
    background-color: #e5e7eb;
    border-radius: 9999px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #1d4ed8);
    border-radius: 9999px;
    transition: width 0.3s ease;
}

.progress-text {
    font-size: 0.875rem;
    color: #6b7280;
}

.job-error {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    padding: 0.75rem;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
}

.error-icon {
    color: #dc2626;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

.error-message {
    color: #dc2626;
    font-size: 0.875rem;
    line-height: 1.4;
}

.job-result {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    padding: 0.75rem;
    background-color: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
}

.result-icon {
    color: #16a34a;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

.result-message {
    color: #16a34a;
    font-size: 0.875rem;
    line-height: 1.4;
}

.job-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.job-action-btn {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
}

.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
}

.empty-state-icon {
    margin: 0 auto 1rem;
}

.empty-state-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.5rem;
}

.empty-state-description {
    color: #6b7280;
    margin-bottom: 2rem;
    max-width: 28rem;
    margin-left: auto;
    margin-right: auto;
}

.pagination-container {
    margin-top: 2rem;
    display: flex;
    justify-content: center;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.pagination-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    background: white;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s;
}

.pagination-btn:hover {
    background-color: #f3f4f6;
    border-color: #9ca3af;
}

.pagination-btn.active {
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

@media (max-width: 768px) {
    .jobs-container {
        padding: 1rem;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
    }
    
    .stats-card {
        padding: 1rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
    
    .job-item {
        padding: 1rem;
    }
    
    .job-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .job-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .job-actions {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<script>
// Auto-refresh for processing jobs
let refreshInterval;

function startAutoRefresh() {
    const processingJobs = document.querySelectorAll('[data-job-id]');
    const hasProcessingJobs = Array.from(processingJobs).some(job => {
        const statusBadge = job.querySelector('.status-badge');
        return statusBadge && (statusBadge.textContent.trim() === 'Processing' || statusBadge.textContent.trim() === 'Pending');
    });
    
    if (hasProcessingJobs) {
        refreshInterval = setInterval(refreshJobs, 10000); // Refresh every 10 seconds
    }
}

function stopAutoRefresh() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }
}

function refreshJobs() {
    const currentUrl = new URL(window.location);
    
    fetch(currentUrl.toString(), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Update stats cards
        const newStatsCards = doc.querySelectorAll('.stats-card');
        const currentStatsCards = document.querySelectorAll('.stats-card');
        
        newStatsCards.forEach((newCard, index) => {
            if (currentStatsCards[index]) {
                currentStatsCards[index].innerHTML = newCard.innerHTML;
            }
        });
        
        // Update jobs list
        const newJobsList = doc.querySelector('.jobs-list');
        const currentJobsList = document.querySelector('.jobs-list');
        
        if (newJobsList && currentJobsList) {
            currentJobsList.innerHTML = newJobsList.innerHTML;
        }
        
        // Restart auto-refresh check
        stopAutoRefresh();
        startAutoRefresh();
        
        // Show notification
        if (window.AurilaApp && window.AurilaApp.notifications) {
            window.AurilaApp.notifications.show('Jobs refreshed', 'success');
        }
    })
    .catch(error => {
        console.error('Error refreshing jobs:', error);
        if (window.AurilaApp && window.AurilaApp.notifications) {
            window.AurilaApp.notifications.show('Failed to refresh jobs', 'error');
        }
    });
}

function cancelJob(jobId) {
    if (!confirm('Are you sure you want to cancel this job?')) {
        return;
    }
    
    fetch(`/jobs/cancel/${jobId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            refreshJobs();
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show('Job cancelled successfully', 'success');
            }
        } else {
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show(data.message || 'Failed to cancel job', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error cancelling job:', error);
        if (window.AurilaApp && window.AurilaApp.notifications) {
            window.AurilaApp.notifications.show('Failed to cancel job', 'error');
        }
    });
}

function retryJob(jobId) {
    if (!confirm('Are you sure you want to retry this job?')) {
        return;
    }
    
    fetch(`/jobs/retry/${jobId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            refreshJobs();
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show('Job queued for retry', 'success');
            }
        } else {
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show(data.message || 'Failed to retry job', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error retrying job:', error);
        if (window.AurilaApp && window.AurilaApp.notifications) {
            window.AurilaApp.notifications.show('Failed to retry job', 'error');
        }
    });
}

function deleteJob(jobId) {
    if (!confirm('Are you sure you want to delete this job? This action cannot be undone.')) {
        return;
    }
    
    fetch(`/jobs/delete/${jobId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            refreshJobs();
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show('Job deleted successfully', 'success');
            }
        } else {
            if (window.AurilaApp && window.AurilaApp.notifications) {
                window.AurilaApp.notifications.show(data.message || 'Failed to delete job', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error deleting job:', error);
        if (window.AurilaApp && window.AurilaApp.notifications) {
            window.AurilaApp.notifications.show('Failed to delete job', 'error');
        }
    });
}

// Initialize auto-refresh on page load
document.addEventListener('DOMContentLoaded', function() {
    startAutoRefresh();
});

// Stop auto-refresh when page is hidden
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        stopAutoRefresh();
    } else {
        startAutoRefresh();
    }
});

// Stop auto-refresh when page is unloaded
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // R key to refresh
    if (e.key === 'r' && !e.ctrlKey && !e.metaKey && !e.altKey) {
        const activeElement = document.activeElement;
        if (activeElement.tagName !== 'INPUT' && activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            refreshJobs();
        }
    }
});
</script>