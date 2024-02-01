<div class="content-edit-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Content</h1>
                <p class="text-gray-600 mt-1">
                    <span class="status-badge status-<?= $content['status'] ?>">
                        <?= ucfirst($content['status']) ?>
                    </span>
                    <span class="mx-2">•</span>
                    Last updated <?= date('M j, Y \a\t H:i', strtotime($content['updated_at'])) ?>
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?= View::url('/content') ?>" class="btn btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Content
                </a>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                        </svg>
                        Actions
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= View::url('/content/score/' . $content['id']) ?>" class="dropdown-item">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Analyze SEO
                        </a>
                        <a href="<?= View::url('/content/optimize/' . $content['id']) ?>" class="dropdown-item">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Optimize Content
                        </a>
                        <a href="<?= View::url('/content/publish/' . $content['id']) ?>" class="dropdown-item">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            Publish
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= View::url('/content/delete/' . $content['id']) ?>" class="dropdown-item text-red-600" onclick="return confirm('Are you sure you want to delete this content?')">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Editor Section -->
        <div class="lg:col-span-3">
            <form id="contentForm" action="<?= View::url('/content/update/' . $content['id']) ?>" method="POST" data-ajax data-autosave>
                <?= \App\Helpers\Csrf::field() ?>
                
                <!-- Basic Info -->
                <div class="card mb-6">
                    <div class="card-header">
                        <h3 class="card-title">Basic Information</h3>
                    </div>
                    <div class="card-body space-y-4">
                        <!-- Title -->
                        <div class="form-group">
                            <label for="title" class="form-label required">Title</label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                class="form-input" 
                                required
                                value="<?= htmlspecialchars($content['title']) ?>"
                                data-validate="required|min:5"
                            >
                        </div>

                        <!-- Slug -->
                        <div class="form-group">
                            <label for="slug" class="form-label">URL Slug</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                    /
                                </span>
                                <input 
                                    type="text" 
                                    id="slug" 
                                    name="slug" 
                                    class="form-input rounded-l-none" 
                                    value="<?= htmlspecialchars($content['slug']) ?>"
                                >
                            </div>
                            <p class="form-help">Leave empty to auto-generate from title</p>
                        </div>

                        <!-- Meta Description -->
                        <div class="form-group">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea 
                                id="meta_description" 
                                name="meta_description" 
                                rows="3" 
                                class="form-textarea" 
                                maxlength="160"
                                placeholder="A brief description for search engines (recommended: 150-160 characters)"
                            ><?= htmlspecialchars($content['meta_description']) ?></textarea>
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>Optimal length: 150-160 characters</span>
                                <span id="metaDescLength"><?= strlen($content['meta_description']) ?>/160</span>
                            </div>
                        </div>

                        <!-- Keywords -->
                        <div class="form-group">
                            <label for="keywords" class="form-label">Keywords</label>
                            <input 
                                type="text" 
                                id="keywords" 
                                name="keywords" 
                                class="form-input" 
                                value="<?= htmlspecialchars($content['keywords']) ?>"
                                placeholder="Comma-separated keywords"
                            >
                        </div>
                    </div>
                </div>

                <!-- Content Editor -->
                <div class="card mb-6">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="card-title">Content</h3>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span id="wordCount"><?= number_format($content['word_count']) ?> words</span>
                                <span id="readingTime"><?= $content['reading_time'] ?> min read</span>
                                <div class="editor-toolbar">
                                    <button type="button" class="toolbar-btn" onclick="togglePreview()" title="Toggle Preview">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <button type="button" class="toolbar-btn" onclick="toggleFullscreen()" title="Fullscreen">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="editor-container">
                            <div class="editor-tabs">
                                <button type="button" class="editor-tab active" data-tab="edit">Edit</button>
                                <button type="button" class="editor-tab" data-tab="preview">Preview</button>
                            </div>
                            
                            <div class="editor-content">
                                <div id="editTab" class="tab-content active">
                                    <textarea 
                                        id="content" 
                                        name="content" 
                                        class="content-editor"
                                        placeholder="Start writing your content here..."
                                    ><?= htmlspecialchars($content['content']) ?></textarea>
                                </div>
                                
                                <div id="previewTab" class="tab-content">
                                    <div id="contentPreview" class="prose max-w-none p-6">
                                        <!-- Preview will be rendered here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings -->
                <div class="card mb-6">
                    <div class="card-header">
                        <h3 class="card-title">Settings</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Status -->
                            <div class="form-group">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="draft" <?= $content['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="published" <?= $content['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                                    <option value="scheduled" <?= $content['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                </select>
                            </div>

                            <!-- Publish Date -->
                            <div class="form-group">
                                <label for="publish_date" class="form-label">Publish Date</label>
                                <input 
                                    type="datetime-local" 
                                    id="publish_date" 
                                    name="publish_date" 
                                    class="form-input"
                                    value="<?= $content['publish_date'] ? date('Y-m-d\TH:i', strtotime($content['publish_date'])) : '' ?>"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button type="submit" class="btn btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            Save Changes
                        </button>
                        <span id="autoSaveStatus" class="text-sm text-gray-500"></span>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <?php if ($content['status'] === 'draft'): ?>
                            <a href="<?= View::url('/content/publish/' . $content['id']) ?>" class="btn btn-secondary">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                Publish
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Content Stats -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Content Stats</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Word Count</span>
                            <span class="text-sm font-medium text-gray-900" id="sidebarWordCount"><?= number_format($content['word_count']) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Reading Time</span>
                            <span class="text-sm font-medium text-gray-900" id="sidebarReadingTime"><?= $content['reading_time'] ?> min</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Characters</span>
                            <span class="text-sm font-medium text-gray-900" id="sidebarCharCount"><?= number_format(strlen($content['content'])) ?></span>
                        </div>
                        <?php if ($content['seo_score']): ?>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">SEO Score</span>
                                <div class="flex items-center">
                                    <span class="w-2 h-2 rounded-full mr-2 <?= $content['seo_score'] >= 80 ? 'bg-green-400' : ($content['seo_score'] >= 60 ? 'bg-yellow-400' : 'bg-red-400') ?>"></span>
                                    <span class="text-sm font-medium text-gray-900"><?= $content['seo_score'] ?>%</span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Created</span>
                            <span class="text-sm font-medium text-gray-900"><?= date('M j, Y', strtotime($content['created_at'])) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Last Updated</span>
                            <span class="text-sm font-medium text-gray-900"><?= date('M j, Y', strtotime($content['updated_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body space-y-3">
                    <a href="<?= View::url('/content/score/' . $content['id']) ?>" class="btn btn-secondary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Analyze SEO
                    </a>
                    <a href="<?= View::url('/content/optimize/' . $content['id']) ?>" class="btn btn-secondary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Optimize Content
                    </a>
                    <a href="<?= View::url('/content/publish/' . $content['id']) ?>" class="btn btn-secondary w-full justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Publish to Platform
                    </a>
                </div>
            </div>

            <!-- SEO Tips -->
            <?php if (!$content['seo_score'] || $content['seo_score'] < 80): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">💡 SEO Tips</h3>
                    </div>
                    <div class="card-body">
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span>Include target keywords in your title and first paragraph</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span>Use headings (H2, H3) to structure your content</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span>Write a compelling meta description (150-160 chars)</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span>Aim for 1000+ words for better search rankings</span>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.content-edit-container {
    padding: 2rem;
}

.page-header {
    margin-bottom: 2rem;
}

.editor-container {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    overflow: hidden;
}

.editor-tabs {
    display: flex;
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.editor-tab {
    padding: 0.75rem 1.5rem;
    background: none;
    border: none;
    color: #6b7280;
    font-medium: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.editor-tab.active {
    color: #3b82f6;
    background-color: white;
    border-bottom: 2px solid #3b82f6;
}

.editor-tab:hover:not(.active) {
    color: #374151;
    background-color: #f3f4f6;
}

.editor-content {
    position: relative;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.content-editor {
    width: 100%;
    min-height: 500px;
    padding: 1.5rem;
    border: none;
    outline: none;
    resize: vertical;
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    font-size: 14px;
    line-height: 1.6;
}

.toolbar-btn {
    padding: 0.5rem;
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    border-radius: 0.25rem;
    transition: all 0.2s;
}

.toolbar-btn:hover {
    color: #374151;
    background-color: #f3f4f6;
}

.prose {
    color: #374151;
    line-height: 1.7;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h1 { font-size: 2rem; }
.prose h2 { font-size: 1.5rem; }
.prose h3 { font-size: 1.25rem; }

.prose p {
    margin-bottom: 1.25rem;
}

.prose ul, .prose ol {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose blockquote {
    border-left: 4px solid #e5e7eb;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6b7280;
}

.prose code {
    background-color: #f3f4f6;
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
}

.prose pre {
    background-color: #1f2937;
    color: #f9fafb;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1.5rem 0;
}

.prose pre code {
    background: none;
    padding: 0;
    color: inherit;
}

@media (max-width: 768px) {
    .content-edit-container {
        padding: 1rem;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
    }
    
    .content-editor {
        min-height: 400px;
        padding: 1rem;
    }
}
</style>

<script>
// Tab switching
document.querySelectorAll('.editor-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const targetTab = this.getAttribute('data-tab');
        
        // Update tab buttons
        document.querySelectorAll('.editor-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        // Update tab content
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        document.getElementById(targetTab + 'Tab').classList.add('active');
        
        // Update preview if switching to preview tab
        if (targetTab === 'preview') {
            updatePreview();
        }
    });
});

// Preview functionality
function togglePreview() {
    const previewTab = document.querySelector('[data-tab="preview"]');
    previewTab.click();
}

function updatePreview() {
    const content = document.getElementById('content').value;
    const preview = document.getElementById('contentPreview');
    
    // Simple markdown-like parsing
    let html = content
        .replace(/^# (.*$)/gim, '<h1>$1</h1>')
        .replace(/^## (.*$)/gim, '<h2>$1</h2>')
        .replace(/^### (.*$)/gim, '<h3>$1</h3>')
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`(.*?)`/g, '<code>$1</code>')
        .replace(/\n\n/g, '</p><p>')
        .replace(/\n/g, '<br>');
    
    if (html && !html.startsWith('<p>')) {
        html = '<p>' + html + '</p>';
    }
    
    preview.innerHTML = html || '<p class="text-gray-500">Start writing to see preview...</p>';
}

// Word count and reading time calculation
function updateStats() {
    const content = document.getElementById('content').value;
    const words = content.trim() ? content.trim().split(/\s+/).length : 0;
    const chars = content.length;
    const readingTime = Math.max(1, Math.ceil(words / 200)); // 200 words per minute
    
    // Update main stats
    document.getElementById('wordCount').textContent = words.toLocaleString() + ' words';
    document.getElementById('readingTime').textContent = readingTime + ' min read';
    
    // Update sidebar stats
    document.getElementById('sidebarWordCount').textContent = words.toLocaleString();
    document.getElementById('sidebarReadingTime').textContent = readingTime + ' min';
    document.getElementById('sidebarCharCount').textContent = chars.toLocaleString();
}

// Meta description character count
function updateMetaDescLength() {
    const metaDesc = document.getElementById('meta_description').value;
    const length = metaDesc.length;
    const counter = document.getElementById('metaDescLength');
    
    counter.textContent = length + '/160';
    
    if (length > 160) {
        counter.classList.add('text-red-500');
        counter.classList.remove('text-gray-500');
    } else if (length > 150) {
        counter.classList.add('text-yellow-500');
        counter.classList.remove('text-gray-500', 'text-red-500');
    } else {
        counter.classList.add('text-gray-500');
        counter.classList.remove('text-red-500', 'text-yellow-500');
    }
}

// Auto-generate slug from title
function generateSlug(title) {
    return title
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const metaDescTextarea = document.getElementById('meta_description');
    
    // Update stats on content change
    contentTextarea.addEventListener('input', updateStats);
    
    // Update meta description length
    metaDescTextarea.addEventListener('input', updateMetaDescLength);
    
    // Auto-generate slug from title
    titleInput.addEventListener('input', function() {
        if (!slugInput.value || slugInput.getAttribute('data-auto') === 'true') {
            const slug = generateSlug(this.value);
            slugInput.value = slug;
            slugInput.setAttribute('data-auto', 'true');
        }
    });
    
    // Mark slug as manually edited
    slugInput.addEventListener('input', function() {
        slugInput.setAttribute('data-auto', 'false');
    });
    
    // Initial stats calculation
    updateStats();
    updateMetaDescLength();
});

// Auto-save functionality
let autoSaveTimeout;
let lastSavedContent = '';

function autoSave() {
    const form = document.getElementById('contentForm');
    const formData = new FormData(form);
    const statusElement = document.getElementById('autoSaveStatus');
    
    // Check if content has changed
    const currentContent = formData.get('content');
    if (currentContent === lastSavedContent) {
        return;
    }
    
    statusElement.textContent = 'Saving...';
    statusElement.className = 'text-sm text-blue-500';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusElement.textContent = 'Saved';
            statusElement.className = 'text-sm text-green-500';
            lastSavedContent = currentContent;
            
            setTimeout(() => {
                statusElement.textContent = '';
            }, 2000);
        } else {
            statusElement.textContent = 'Save failed';
            statusElement.className = 'text-sm text-red-500';
        }
    })
    .catch(error => {
        statusElement.textContent = 'Save failed';
        statusElement.className = 'text-sm text-red-500';
        console.error('Auto-save error:', error);
    });
}

// Set up auto-save
document.querySelectorAll('#contentForm input, #contentForm textarea, #contentForm select').forEach(element => {
    element.addEventListener('input', function() {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(autoSave, 2000); // Auto-save after 2 seconds of inactivity
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + S to save
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        document.getElementById('contentForm').submit();
    }
    
    // Ctrl/Cmd + P to toggle preview
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        togglePreview();
    }
});

// Fullscreen functionality
function toggleFullscreen() {
    const container = document.querySelector('.editor-container');
    
    if (!document.fullscreenElement) {
        container.requestFullscreen().catch(err => {
            console.error('Error attempting to enable fullscreen:', err);
        });
    } else {
        document.exitFullscreen();
    }
}

// Handle fullscreen changes
document.addEventListener('fullscreenchange', function() {
    const container = document.querySelector('.editor-container');
    
    if (document.fullscreenElement) {
        container.classList.add('fullscreen-editor');
    } else {
        container.classList.remove('fullscreen-editor');
    }
});
</script>

<style>
.fullscreen-editor {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 9999;
    background: white;
}

.fullscreen-editor .content-editor {
    height: calc(100vh - 120px);
    min-height: calc(100vh - 120px);
}
</style>