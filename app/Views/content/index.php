<div class="content-index-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Content Library</h1>
                <p class="text-gray-600 mt-1">Manage and organize your content</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?= View::url('/content/new') ?>" class="btn btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Content
                </a>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="filters-section">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="flex flex-wrap items-center gap-4" id="filterForm">
                    <!-- Search -->
                    <div class="flex-1 min-w-64">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search content..." 
                                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                class="form-input pl-10"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="min-w-32">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="draft" <?= ($_GET['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($_GET['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="scheduled" <?= ($_GET['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div class="min-w-32">
                        <select name="sort" class="form-select">
                            <option value="updated_at" <?= ($_GET['sort'] ?? 'updated_at') === 'updated_at' ? 'selected' : '' ?>>Last Updated</option>
                            <option value="created_at" <?= ($_GET['sort'] ?? '') === 'created_at' ? 'selected' : '' ?>>Date Created</option>
                            <option value="title" <?= ($_GET['sort'] ?? '') === 'title' ? 'selected' : '' ?>>Title</option>
                            <option value="seo_score" <?= ($_GET['sort'] ?? '') === 'seo_score' ? 'selected' : '' ?>>SEO Score</option>
                            <option value="word_count" <?= ($_GET['sort'] ?? '') === 'word_count' ? 'selected' : '' ?>>Word Count</option>
                        </select>
                    </div>

                    <!-- Order -->
                    <div class="min-w-24">
                        <select name="order" class="form-select">
                            <option value="desc" <?= ($_GET['order'] ?? 'desc') === 'desc' ? 'selected' : '' ?>>Desc</option>
                            <option value="asc" <?= ($_GET['order'] ?? '') === 'asc' ? 'selected' : '' ?>>Asc</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <button type="submit" class="btn btn-secondary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                        </svg>
                        Filter
                    </button>

                    <!-- Clear Filters -->
                    <?php if (!empty($_GET['search']) || !empty($_GET['status']) || !empty($_GET['sort']) || !empty($_GET['order'])): ?>
                        <a href="<?= View::url('/content') ?>" class="btn btn-ghost">
                            Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Content Grid/List -->
    <div class="content-grid">
        <?php if (empty($content)): ?>
            <!-- Empty State -->
            <div class="empty-state">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                            No content found
                        <?php else: ?>
                            No content yet
                        <?php endif; ?>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                            Try adjusting your search or filter criteria.
                        <?php else: ?>
                            Get started by creating your first piece of content.
                        <?php endif; ?>
                    </p>
                    <div class="mt-6">
                        <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
                            <a href="<?= View::url('/content') ?>" class="btn btn-secondary mr-3">
                                Clear Filters
                            </a>
                        <?php endif; ?>
                        <a href="<?= View::url('/content/new') ?>" class="btn btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Create Content
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Content Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($content as $item): ?>
                    <div class="content-card">
                        <div class="card">
                            <div class="card-body">
                                <!-- Status Badge -->
                                <div class="flex items-center justify-between mb-3">
                                    <span class="status-badge status-<?= $item['status'] ?>">
                                        <?= ucfirst($item['status']) ?>
                                    </span>
                                    <div class="flex items-center space-x-1">
                                        <!-- SEO Score -->
                                        <?php if ($item['seo_score']): ?>
                                            <div class="flex items-center text-xs text-gray-500">
                                                <span class="w-2 h-2 rounded-full mr-1 <?= $item['seo_score'] >= 80 ? 'bg-green-400' : ($item['seo_score'] >= 60 ? 'bg-yellow-400' : 'bg-red-400') ?>"></span>
                                                <?= $item['seo_score'] ?>%
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Dropdown Menu -->
                                        <div class="dropdown">
                                            <button class="dropdown-toggle p-1 hover:bg-gray-100 rounded" type="button">
                                                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="<?= View::url('/content/edit/' . $item['id']) ?>" class="dropdown-item">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    Edit
                                                </a>
                                                <a href="<?= View::url('/content/score/' . $item['id']) ?>" class="dropdown-item">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                    </svg>
                                                    SEO Score
                                                </a>
                                                <a href="<?= View::url('/content/optimize/' . $item['id']) ?>" class="dropdown-item">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                    </svg>
                                                    Optimize
                                                </a>
                                                <a href="<?= View::url('/content/publish/' . $item['id']) ?>" class="dropdown-item">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                    </svg>
                                                    Publish
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="<?= View::url('/content/delete/' . $item['id']) ?>" class="dropdown-item text-red-600" onclick="return confirm('Are you sure you want to delete this content?')">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                    <a href="<?= View::url('/content/edit/' . $item['id']) ?>" class="hover:text-primary">
                                        <?= htmlspecialchars($item['title']) ?>
                                    </a>
                                </h3>

                                <!-- Meta Description -->
                                <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                                    <?= htmlspecialchars($item['meta_description'] ?: 'No description available') ?>
                                </p>

                                <!-- Stats -->
                                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                                    <div class="flex items-center space-x-4">
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                            <?= number_format($item['word_count']) ?> words
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <?= $item['reading_time'] ?> min
                                        </span>
                                    </div>
                                    <span><?= date('M j, Y', strtotime($item['updated_at'])) ?></span>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center space-x-2">
                                    <a href="<?= View::url('/content/edit/' . $item['id']) ?>" class="btn btn-sm btn-primary flex-1">
                                        Edit
                                    </a>
                                    <?php if ($item['status'] === 'draft'): ?>
                                        <a href="<?= View::url('/content/publish/' . $item['id']) ?>" class="btn btn-sm btn-secondary">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination-container">
                    <nav class="flex items-center justify-between">
                        <div class="flex-1 flex justify-between sm:hidden">
                            <!-- Mobile pagination -->
                            <?php if ($current_page > 1): ?>
                                <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $current_page - 1]))) ?>" class="btn btn-secondary">
                                    Previous
                                </a>
                            <?php endif; ?>
                            <?php if ($current_page < $total_pages): ?>
                                <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $current_page + 1]))) ?>" class="btn btn-secondary">
                                    Next
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Showing
                                    <span class="font-medium"><?= (($current_page - 1) * $per_page) + 1 ?></span>
                                    to
                                    <span class="font-medium"><?= min($current_page * $per_page, $total_content) ?></span>
                                    of
                                    <span class="font-medium"><?= $total_content ?></span>
                                    results
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                    <!-- Previous -->
                                    <?php if ($current_page > 1): ?>
                                        <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $current_page - 1]))) ?>" class="pagination-item pagination-prev">
                                            <span class="sr-only">Previous</span>
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Page numbers -->
                                    <?php
                                    $start = max(1, $current_page - 2);
                                    $end = min($total_pages, $current_page + 2);
                                    
                                    if ($start > 1): ?>
                                        <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>" class="pagination-item">1</a>
                                        <?php if ($start > 2): ?>
                                            <span class="pagination-item pagination-dots">...</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = $start; $i <= $end; $i++): ?>
                                        <?php if ($i == $current_page): ?>
                                            <span class="pagination-item pagination-current"><?= $i ?></span>
                                        <?php else: ?>
                                            <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>" class="pagination-item"><?= $i ?></a>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <?php if ($end < $total_pages): ?>
                                        <?php if ($end < $total_pages - 1): ?>
                                            <span class="pagination-item pagination-dots">...</span>
                                        <?php endif; ?>
                                        <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $total_pages]))) ?>" class="pagination-item"><?= $total_pages ?></a>
                                    <?php endif; ?>
                                    
                                    <!-- Next -->
                                    <?php if ($current_page < $total_pages): ?>
                                        <a href="<?= View::url('/content?' . http_build_query(array_merge($_GET, ['page' => $current_page + 1]))) ?>" class="pagination-item pagination-next">
                                            <span class="sr-only">Next</span>
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </nav>
                            </div>
                        </div>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.content-index-container {
    padding: 2rem;
}

.page-header {
    margin-bottom: 2rem;
}

.filters-section {
    margin-bottom: 2rem;
}

.content-grid {
    /* Grid styles handled by Tailwind classes */
}

.content-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.content-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.pagination-container {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #e5e7eb;
}

.pagination-item {
    position: relative;
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    text-sm;
    font-medium;
    text-gray-500;
    background-color: white;
    border: 1px solid #d1d5db;
    text-decoration: none;
    transition: all 0.2s;
}

.pagination-item:hover {
    background-color: #f9fafb;
    text-color: #374151;
}

.pagination-item.pagination-current {
    z-index: 10;
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

.pagination-item.pagination-prev {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}

.pagination-item.pagination-next {
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}

.pagination-item.pagination-dots {
    cursor: default;
}

.pagination-item.pagination-dots:hover {
    background-color: white;
    color: #6b7280;
}

@media (max-width: 768px) {
    .content-index-container {
        padding: 1rem;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
    }
    
    .filters-section .flex {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filters-section .flex > div {
        margin-bottom: 0.5rem;
    }
}
</style>

<script>
// Auto-submit form on filter change
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('filterForm');
    const selects = form.querySelectorAll('select');
    
    selects.forEach(select => {
        select.addEventListener('change', function() {
            form.submit();
        });
    });
    
    // Search with debounce
    const searchInput = form.querySelector('input[name="search"]');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            form.submit();
        }, 500);
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for search focus
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.querySelector('input[name="search"]').focus();
    }
    
    // Ctrl/Cmd + N for new content
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '<?= View::url('/content/new') ?>';
    }
});
</script>