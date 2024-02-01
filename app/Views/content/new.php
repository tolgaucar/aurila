<div class="content-new-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Create New Content</h1>
                <p class="text-gray-600 mt-1">Generate AI-powered content for your audience</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?= View::url('/content') ?>" class="btn btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Content
                </a>
            </div>
        </div>
    </div>

    <!-- Credits Info -->
    <div class="credits-info mb-6">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                    <span class="text-sm font-medium text-blue-800">
                        Available Credits: <span class="font-bold"><?= number_format($credits) ?></span>
                    </span>
                </div>
                <div class="text-xs text-blue-600">
                    Content generation costs 5-15 credits depending on length
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <form id="contentForm" action="<?= View::url('/content/generate') ?>" method="POST" data-ajax>
                <?= \App\Helpers\Csrf::field() ?>
                
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Content Details</h3>
                        <p class="text-sm text-gray-600">Provide the basic information for your content</p>
                    </div>
                    <div class="card-body space-y-6">
                        <!-- Topic/Title -->
                        <div class="form-group">
                            <label for="topic" class="form-label required">Topic or Title</label>
                            <input 
                                type="text" 
                                id="topic" 
                                name="topic" 
                                class="form-input" 
                                placeholder="e.g., How to Start a Successful Blog in 2024"
                                required
                                data-validate="required|min:5"
                                value="<?= htmlspecialchars($_POST['topic'] ?? '') ?>"
                            >
                            <p class="form-help">Be specific about what you want to write about. This will be used as the main topic for your content.</p>
                        </div>

                        <!-- Keywords -->
                        <div class="form-group">
                            <label for="keywords" class="form-label">Target Keywords</label>
                            <input 
                                type="text" 
                                id="keywords" 
                                name="keywords" 
                                class="form-input" 
                                placeholder="e.g., blogging, content marketing, SEO"
                                value="<?= htmlspecialchars($_POST['keywords'] ?? '') ?>"
                            >
                            <p class="form-help">Comma-separated keywords to optimize for SEO (optional but recommended).</p>
                        </div>

                        <!-- Target Audience -->
                        <div class="form-group">
                            <label for="audience" class="form-label">Target Audience</label>
                            <input 
                                type="text" 
                                id="audience" 
                                name="audience" 
                                class="form-input" 
                                placeholder="e.g., Small business owners, Marketing professionals"
                                value="<?= htmlspecialchars($_POST['audience'] ?? '') ?>"
                            >
                            <p class="form-help">Who is this content for? This helps tailor the tone and complexity.</p>
                        </div>

                        <!-- Content Brief -->
                        <div class="form-group">
                            <label for="brief" class="form-label">Content Brief</label>
                            <textarea 
                                id="brief" 
                                name="brief" 
                                rows="4" 
                                class="form-textarea" 
                                placeholder="Provide additional context, specific points to cover, or any special requirements..."
                            ><?= htmlspecialchars($_POST['brief'] ?? '') ?></textarea>
                            <p class="form-help">Optional: Add specific points you want covered or any special requirements.</p>
                        </div>
                    </div>
                </div>

                <!-- Content Settings -->
                <div class="card mt-6">
                    <div class="card-header">
                        <h3 class="card-title">Content Settings</h3>
                        <p class="text-sm text-gray-600">Customize how your content will be generated</p>
                    </div>
                    <div class="card-body space-y-6">
                        <!-- Length -->
                        <div class="form-group">
                            <label for="length" class="form-label required">Content Length</label>
                            <select id="length" name="length" class="form-select" required>
                                <option value="">Select length...</option>
                                <option value="short" <?= ($_POST['length'] ?? '') === 'short' ? 'selected' : '' ?>>Short (500-800 words) - 5 credits</option>
                                <option value="medium" <?= ($_POST['length'] ?? '') === 'medium' ? 'selected' : '' ?>>Medium (800-1500 words) - 10 credits</option>
                                <option value="long" <?= ($_POST['length'] ?? '') === 'long' ? 'selected' : '' ?>>Long (1500-2500 words) - 15 credits</option>
                            </select>
                            <p class="form-help">Longer content typically performs better for SEO but costs more credits.</p>
                        </div>

                        <!-- Language -->
                        <div class="form-group">
                            <label for="language" class="form-label required">Language</label>
                            <select id="language" name="language" class="form-select" required>
                                <option value="">Select language...</option>
                                <option value="english" <?= ($_POST['language'] ?? 'english') === 'english' ? 'selected' : '' ?>>English</option>
                                <option value="turkish" <?= ($_POST['language'] ?? '') === 'turkish' ? 'selected' : '' ?>>Turkish</option>
                                <option value="spanish" <?= ($_POST['language'] ?? '') === 'spanish' ? 'selected' : '' ?>>Spanish</option>
                                <option value="french" <?= ($_POST['language'] ?? '') === 'french' ? 'selected' : '' ?>>French</option>
                                <option value="german" <?= ($_POST['language'] ?? '') === 'german' ? 'selected' : '' ?>>German</option>
                                <option value="italian" <?= ($_POST['language'] ?? '') === 'italian' ? 'selected' : '' ?>>Italian</option>
                                <option value="portuguese" <?= ($_POST['language'] ?? '') === 'portuguese' ? 'selected' : '' ?>>Portuguese</option>
                            </select>
                        </div>

                        <!-- Tone -->
                        <div class="form-group">
                            <label for="tone" class="form-label required">Writing Tone</label>
                            <select id="tone" name="tone" class="form-select" required>
                                <option value="">Select tone...</option>
                                <option value="professional" <?= ($_POST['tone'] ?? 'professional') === 'professional' ? 'selected' : '' ?>>Professional</option>
                                <option value="casual" <?= ($_POST['tone'] ?? '') === 'casual' ? 'selected' : '' ?>>Casual & Friendly</option>
                                <option value="authoritative" <?= ($_POST['tone'] ?? '') === 'authoritative' ? 'selected' : '' ?>>Authoritative</option>
                                <option value="conversational" <?= ($_POST['tone'] ?? '') === 'conversational' ? 'selected' : '' ?>>Conversational</option>
                                <option value="educational" <?= ($_POST['tone'] ?? '') === 'educational' ? 'selected' : '' ?>>Educational</option>
                                <option value="persuasive" <?= ($_POST['tone'] ?? '') === 'persuasive' ? 'selected' : '' ?>>Persuasive</option>
                            </select>
                        </div>

                        <!-- Content Type -->
                        <div class="form-group">
                            <label for="content_type" class="form-label required">Content Type</label>
                            <select id="content_type" name="content_type" class="form-select" required>
                                <option value="">Select type...</option>
                                <option value="blog_post" <?= ($_POST['content_type'] ?? 'blog_post') === 'blog_post' ? 'selected' : '' ?>>Blog Post</option>
                                <option value="article" <?= ($_POST['content_type'] ?? '') === 'article' ? 'selected' : '' ?>>Article</option>
                                <option value="guide" <?= ($_POST['content_type'] ?? '') === 'guide' ? 'selected' : '' ?>>How-to Guide</option>
                                <option value="listicle" <?= ($_POST['content_type'] ?? '') === 'listicle' ? 'selected' : '' ?>>Listicle</option>
                                <option value="review" <?= ($_POST['content_type'] ?? '') === 'review' ? 'selected' : '' ?>>Product Review</option>
                                <option value="comparison" <?= ($_POST['content_type'] ?? '') === 'comparison' ? 'selected' : '' ?>>Comparison</option>
                                <option value="news" <?= ($_POST['content_type'] ?? '') === 'news' ? 'selected' : '' ?>>News Article</option>
                            </select>
                        </div>

                        <!-- Include Elements -->
                        <div class="form-group">
                            <label class="form-label">Include Elements</label>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="include_faq" value="1" class="form-checkbox" <?= !empty($_POST['include_faq']) ? 'checked' : '' ?>>
                                    <span class="ml-2 text-sm text-gray-700">FAQ Section</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="include_conclusion" value="1" class="form-checkbox" checked>
                                    <span class="ml-2 text-sm text-gray-700">Conclusion</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="include_meta" value="1" class="form-checkbox" checked>
                                    <span class="ml-2 text-sm text-gray-700">Meta Description & Title</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="include_outline" value="1" class="form-checkbox" <?= !empty($_POST['include_outline']) ? 'checked' : '' ?>>
                                    <span class="ml-2 text-sm text-gray-700">Content Outline (H2/H3 structure)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8">
                    <button type="submit" class="btn btn-primary btn-lg w-full" id="generateBtn">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span id="generateBtnText">Generate Content</span>
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-2">
                        Content generation typically takes 30-60 seconds
                    </p>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Tips Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">💡 Pro Tips</h3>
                </div>
                <div class="card-body">
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Be specific with your topic for better results</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Include 3-5 target keywords for better SEO</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Longer content typically ranks better</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>You can always edit and optimize after generation</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Examples Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📝 Topic Examples</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <div class="example-topic" onclick="fillExample(this)" data-topic="10 Essential SEO Tips for Small Businesses in 2024" data-keywords="SEO, small business, digital marketing" data-audience="Small business owners">
                            <h4 class="text-sm font-medium text-gray-900 cursor-pointer hover:text-primary">10 Essential SEO Tips for Small Businesses</h4>
                            <p class="text-xs text-gray-500">SEO, Marketing</p>
                        </div>
                        <div class="example-topic" onclick="fillExample(this)" data-topic="How to Create a Content Marketing Strategy That Actually Works" data-keywords="content marketing, strategy, digital marketing" data-audience="Marketing professionals">
                            <h4 class="text-sm font-medium text-gray-900 cursor-pointer hover:text-primary">Content Marketing Strategy Guide</h4>
                            <p class="text-xs text-gray-500">Marketing, Strategy</p>
                        </div>
                        <div class="example-topic" onclick="fillExample(this)" data-topic="The Complete Guide to Social Media Marketing for E-commerce" data-keywords="social media, e-commerce, online marketing" data-audience="E-commerce business owners">
                            <h4 class="text-sm font-medium text-gray-900 cursor-pointer hover:text-primary">Social Media for E-commerce</h4>
                            <p class="text-xs text-gray-500">Social Media, E-commerce</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Content -->
            <?php if (!empty($recent_content)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">📚 Recent Content</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="divide-y divide-gray-200">
                            <?php foreach (array_slice($recent_content, 0, 3) as $content): ?>
                                <div class="p-4">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        <a href="<?= View::url('/content/edit/' . $content['id']) ?>" class="hover:text-primary">
                                            <?= htmlspecialchars($content['title']) ?>
                                        </a>
                                    </h4>
                                    <div class="mt-1 flex items-center text-xs text-gray-500 space-x-2">
                                        <span class="status-badge status-<?= $content['status'] ?>">
                                            <?= ucfirst($content['status']) ?>
                                        </span>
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

<style>
.content-new-container {
    padding: 2rem;
}

.page-header {
    margin-bottom: 2rem;
}

.example-topic {
    padding: 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
}

.example-topic:hover {
    border-color: #3b82f6;
    background-color: #f8fafc;
}

.form-checkbox {
    width: 1rem;
    height: 1rem;
    color: #3b82f6;
    border-radius: 0.25rem;
    border: 1px solid #d1d5db;
}

.form-checkbox:checked {
    background-color: #3b82f6;
    border-color: #3b82f6;
}

@media (max-width: 768px) {
    .content-new-container {
        padding: 1rem;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
    }
}
</style>

<script>
function fillExample(element) {
    const topic = element.getAttribute('data-topic');
    const keywords = element.getAttribute('data-keywords');
    const audience = element.getAttribute('data-audience');
    
    document.getElementById('topic').value = topic;
    document.getElementById('keywords').value = keywords;
    document.getElementById('audience').value = audience;
    
    // Add visual feedback
    element.style.backgroundColor = '#dbeafe';
    element.style.borderColor = '#3b82f6';
    
    setTimeout(() => {
        element.style.backgroundColor = '';
        element.style.borderColor = '';
    }, 1000);
}

// Update credit cost based on length selection
document.getElementById('length').addEventListener('change', function() {
    const creditCosts = {
        'short': 5,
        'medium': 10,
        'long': 15
    };
    
    const cost = creditCosts[this.value] || 0;
    const btn = document.getElementById('generateBtn');
    const btnText = document.getElementById('generateBtnText');
    
    if (cost > 0) {
        btnText.textContent = `Generate Content (${cost} credits)`;
    } else {
        btnText.textContent = 'Generate Content';
    }
});

// Form submission handling
document.getElementById('contentForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('generateBtn');
    const btnText = document.getElementById('generateBtnText');
    
    // Check if user has enough credits
    const length = document.getElementById('length').value;
    const creditCosts = {
        'short': 5,
        'medium': 10,
        'long': 15
    };
    
    const cost = creditCosts[length] || 0;
    const availableCredits = <?= $credits ?>;
    
    if (cost > availableCredits) {
        e.preventDefault();
        AurilaApp.notifications.show(`You need ${cost} credits but only have ${availableCredits}. Please upgrade your plan.`, 'error');
        return;
    }
    
    // Update button state
    btn.disabled = true;
    btn.classList.add('loading');
    btnText.textContent = 'Generating Content...';
    
    // Add spinner
    const spinner = document.createElement('div');
    spinner.className = 'animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2';
    btn.insertBefore(spinner, btnText);
});

// Auto-save form data
let autoSaveTimeout;
const formInputs = document.querySelectorAll('#contentForm input, #contentForm select, #contentForm textarea');

formInputs.forEach(input => {
    input.addEventListener('input', function() {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => {
            saveFormData();
        }, 1000);
    });
});

function saveFormData() {
    const formData = new FormData(document.getElementById('contentForm'));
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    localStorage.setItem('aurila_content_form', JSON.stringify(data));
}

function loadFormData() {
    const saved = localStorage.getItem('aurila_content_form');
    if (saved) {
        try {
            const data = JSON.parse(saved);
            
            Object.keys(data).forEach(key => {
                const element = document.querySelector(`[name="${key}"]`);
                if (element) {
                    if (element.type === 'checkbox') {
                        element.checked = data[key] === '1';
                    } else {
                        element.value = data[key];
                    }
                }
            });
        } catch (e) {
            console.error('Error loading saved form data:', e);
        }
    }
}

// Load saved data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadFormData();
    
    // Clear saved data when form is successfully submitted
    document.getElementById('contentForm').addEventListener('submit', function() {
        setTimeout(() => {
            localStorage.removeItem('aurila_content_form');
        }, 1000);
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + Enter to submit form
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('contentForm').submit();
    }
});
</script>