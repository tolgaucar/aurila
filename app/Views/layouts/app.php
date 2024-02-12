<?php
require_once __DIR__ . '/../../Helpers/View.php';
require_once __DIR__ . '/../../Helpers/Auth.php';
require_once __DIR__ . '/../../Helpers/Csrf.php';
?>
<!DOCTYPE html>
<html lang="<?= $language ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= Csrf::token() ?>">
    
    <title><?= $title ?? 'Aurila.io - AI Content Creation Platform' ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?= $description ?? 'Create, optimize and publish SEO-friendly content with AI. Perfect for startups and content creators.' ?>">
    <meta name="keywords" content="<?= $keywords ?? 'AI content creation, SEO optimization, content marketing, blog automation' ?>">
    <meta name="author" content="Aurila.io">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= $title ?? 'Aurila.io - AI Content Creation Platform' ?>">
    <meta property="og:description" content="<?= $description ?? 'Create, optimize and publish SEO-friendly content with AI.' ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= View::url() ?>">
    <meta property="og:image" content="<?= View::asset('images/og-image.png') ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title ?? 'Aurila.io' ?>">
    <meta name="twitter:description" content="<?= $description ?? 'AI Content Creation Platform' ?>">
    <meta name="twitter:image" content="<?= View::asset('images/og-image.png') ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= View::asset('images/favicon.svg') ?>">
    <link rel="apple-touch-icon" href="<?= View::asset('images/favicon.svg') ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= View::asset('css/app.css') ?>">
    
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?= View::asset($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Custom Styles -->
    <style>
        .logo {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .content-editor {
            min-height: 500px;
        }
        
        .markdown-preview {
            min-height: 500px;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            padding: var(--space-4);
            background: white;
        }
        
        .sidebar-brand {
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-200);
        }
        
        .workspace-selector {
            padding: var(--space-4);
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stats-card .stats-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }
        
        .progress-bar {
            height: 8px;
            background: var(--gray-200);
            border-radius: var(--radius-full);
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .content-status-draft { color: var(--gray-500); }
        .content-status-scheduled { color: var(--warning); }
        .content-status-published { color: var(--success); }
        
        .job-status-pending { color: var(--gray-500); }
        .job-status-running { color: var(--info); }
        .job-status-done { color: var(--success); }
        .job-status-failed { color: var(--error); }
        
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 30;
            display: none;
        }
        
        .mobile-menu-overlay.active {
            display: block;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    
    <!-- Sidebar -->
    <?php if (Auth::check()): ?>
        <aside class="sidebar">
            <!-- Brand -->
            <div class="sidebar-brand">
                <a href="<?= View::url('/dashboard') ?>" class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="logo">Aurila.io</span>
                </a>
            </div>
            
            <!-- Workspace Selector -->
            <?php if (Auth::getWorkspaceId()): ?>
                <?php $workspace = \App\Models\Workspace::find(Auth::getWorkspaceId()); ?>
                <div class="workspace-selector">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-sm"><?= htmlspecialchars($workspace['name']) ?></div>
                            <div class="text-xs text-gray-500"><?= ucfirst(Auth::getRole()) ?></div>
                        </div>
                        <a href="<?= View::url('/dashboard/workspace-selector') ?>" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Navigation -->
            <nav class="sidebar-nav">
                <a href="<?= View::url('/dashboard') ?>" class="sidebar-nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z"/>
                    </svg>
                    Dashboard
                </a>
                
                <a href="<?= View::url('/content') ?>" class="sidebar-nav-item <?= $currentPage === 'content' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Content
                </a>
                
                <a href="<?= View::url('/jobs') ?>" class="sidebar-nav-item <?= $currentPage === 'jobs' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Jobs
                </a>
                
                <a href="<?= View::url('/integrations') ?>" class="sidebar-nav-item <?= $currentPage === 'integrations' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                    </svg>
                    Integrations
                </a>
                
                <a href="<?= View::url('/autoblog') ?>" class="sidebar-nav-item <?= $currentPage === 'autoblog' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Autoblog
                </a>
                
                <div class="border-t border-gray-200 my-4"></div>
                
                <a href="<?= View::url('/settings') ?>" class="sidebar-nav-item <?= $currentPage === 'settings' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Settings
                </a>
                
                <a href="<?= View::url('/billing') ?>" class="sidebar-nav-item <?= $currentPage === 'billing' ? 'active' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Billing
                </a>
            </nav>
        </aside>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="<?= Auth::check() ? 'main-content' : 'w-full' ?>">
        <!-- Header -->
        <?php if (Auth::check()): ?>
            <header class="header">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <!-- Mobile Menu Toggle -->
                        <button class="md:hidden" data-sidebar-toggle>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900"><?= $pageTitle ?? 'Dashboard' ?></h1>
                            <?php if (isset($pageDescription)): ?>
                                <p class="text-sm text-gray-500"><?= $pageDescription ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <!-- Credits Display -->
                        <?php if (Auth::getWorkspaceId()): ?>
                            <?php $billing = \App\Models\Billing::getAccount(Auth::getWorkspaceId()); ?>
                            <div class="flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="font-medium"><?= number_format($billing['credits_remaining']) ?></span>
                                <span class="text-gray-500">credits</span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- User Menu -->
                        <div class="relative" data-dropdown>
                            <button class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100" data-dropdown-trigger>
                                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-medium">
                                    <?= strtoupper(substr(Auth::user()['name'], 0, 1)) ?>
                                </div>
                                <span class="hidden md:block font-medium"><?= htmlspecialchars(Auth::user()['name']) ?></span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border hidden" data-dropdown-menu>
                                <div class="py-1">
                                    <a href="<?= View::url('/profile') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Profile Settings
                                    </a>
                                    <a href="<?= View::url('/billing') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Billing
                                    </a>
                                    <div class="border-t border-gray-100"></div>
                                    <a href="<?= View::url('/auth/logout') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Sign Out
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
        <?php endif; ?>
        
        <!-- Page Content -->
        <div class="<?= Auth::check() ? 'p-6' : '' ?>">
            <!-- Flash Messages -->
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success mb-6">
                    <?= htmlspecialchars($_SESSION['flash_success']) ?>
                    <?php unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-error mb-6">
                    <?= htmlspecialchars($_SESSION['flash_error']) ?>
                    <?php unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['flash_warning'])): ?>
                <div class="alert alert-warning mb-6">
                    <?= htmlspecialchars($_SESSION['flash_warning']) ?>
                    <?php unset($_SESSION['flash_warning']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['flash_info'])): ?>
                <div class="alert alert-info mb-6">
                    <?= htmlspecialchars($_SESSION['flash_info']) ?>
                    <?php unset($_SESSION['flash_info']); ?>
                </div>
            <?php endif; ?>
            
            <!-- Main Content Area -->
            <?= $content ?>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="<?= View::asset('js/app.js') ?>"></script>
    
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?= View::asset($js) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Custom Scripts -->
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('[data-sidebar-toggle]');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('mobileMenuOverlay');
            
            if (mobileToggle && sidebar) {
                mobileToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('active');
                });
                
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                });
            }
        });
        
        // Auto-hide flash messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    </script>
    
    <?php if (isset($inlineJS)): ?>
        <script><?= $inlineJS ?></script>
    <?php endif; ?>
</body>
</html>