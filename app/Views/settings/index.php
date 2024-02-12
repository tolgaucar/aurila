<div class="settings-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
                <p class="text-gray-600 mt-1">Manage your account, workspace, and preferences</p>
            </div>
        </div>
    </div>

    <!-- Settings Navigation -->
    <div class="settings-layout">
        <div class="settings-sidebar">
            <nav class="settings-nav">
                <a href="#profile" class="settings-nav-item active" data-tab="profile">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </a>
                <a href="#workspace" class="settings-nav-item" data-tab="workspace">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H5m0 0h2M7 7h10M7 11h10M7 15h10"/>
                    </svg>
                    Workspace
                </a>
                <a href="#billing" class="settings-nav-item" data-tab="billing">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Billing
                </a>
                <a href="#integrations" class="settings-nav-item" data-tab="integrations">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    Integrations
                </a>
                <a href="#api" class="settings-nav-item" data-tab="api">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                    API Keys
                </a>
                <a href="#preferences" class="settings-nav-item" data-tab="preferences">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
                    </svg>
                    Preferences
                </a>
                <a href="#security" class="settings-nav-item" data-tab="security">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Security
                </a>
            </nav>
        </div>

        <div class="settings-content">
            <!-- Profile Tab -->
            <div id="profileTab" class="settings-tab active">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Profile Information</h3>
                        <p class="card-description">Update your personal information and profile settings.</p>
                    </div>
                    <div class="card-body">
                        <form id="profileForm" action="<?= View::url('/settings/profile') ?>" method="POST" data-ajax>
                            <?= \App\Helpers\Csrf::field() ?>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="full_name" class="form-label required">Full Name</label>
                                    <input 
                                        type="text" 
                                        id="full_name" 
                                        name="full_name" 
                                        class="form-input" 
                                        required
                                        value="<?= htmlspecialchars($user['full_name']) ?>"
                                    >
                                </div>
                                
                                <div class="form-group">
                                    <label for="email" class="form-label required">Email Address</label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        class="form-input" 
                                        required
                                        value="<?= htmlspecialchars($user['email']) ?>"
                                    >
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select id="timezone" name="timezone" class="form-select">
                                        <option value="UTC" <?= ($user['timezone'] ?? 'UTC') === 'UTC' ? 'selected' : '' ?>>UTC</option>
                                        <option value="America/New_York" <?= ($user['timezone'] ?? '') === 'America/New_York' ? 'selected' : '' ?>>Eastern Time</option>
                                        <option value="America/Chicago" <?= ($user['timezone'] ?? '') === 'America/Chicago' ? 'selected' : '' ?>>Central Time</option>
                                        <option value="America/Denver" <?= ($user['timezone'] ?? '') === 'America/Denver' ? 'selected' : '' ?>>Mountain Time</option>
                                        <option value="America/Los_Angeles" <?= ($user['timezone'] ?? '') === 'America/Los_Angeles' ? 'selected' : '' ?>>Pacific Time</option>
                                        <option value="Europe/London" <?= ($user['timezone'] ?? '') === 'Europe/London' ? 'selected' : '' ?>>London</option>
                                        <option value="Europe/Paris" <?= ($user['timezone'] ?? '') === 'Europe/Paris' ? 'selected' : '' ?>>Paris</option>
                                        <option value="Europe/Istanbul" <?= ($user['timezone'] ?? '') === 'Europe/Istanbul' ? 'selected' : '' ?>>Istanbul</option>
                                        <option value="Asia/Tokyo" <?= ($user['timezone'] ?? '') === 'Asia/Tokyo' ? 'selected' : '' ?>>Tokyo</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="language" class="form-label">Language</label>
                                    <select id="language" name="language" class="form-select">
                                        <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                        <option value="tr" <?= ($user['language'] ?? '') === 'tr' ? 'selected' : '' ?>>Türkçe</option>
                                        <option value="es" <?= ($user['language'] ?? '') === 'es' ? 'selected' : '' ?>>Español</option>
                                        <option value="fr" <?= ($user['language'] ?? '') === 'fr' ? 'selected' : '' ?>>Français</option>
                                        <option value="de" <?= ($user['language'] ?? '') === 'de' ? 'selected' : '' ?>>Deutsch</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Workspace Tab -->
            <div id="workspaceTab" class="settings-tab">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Workspace Settings</h3>
                        <p class="card-description">Manage your workspace information and settings.</p>
                    </div>
                    <div class="card-body">
                        <form id="workspaceForm" action="<?= View::url('/settings/workspace') ?>" method="POST" data-ajax>
                            <?= \App\Helpers\Csrf::field() ?>
                            
                            <div class="form-group">
                                <label for="workspace_name" class="form-label required">Workspace Name</label>
                                <input 
                                    type="text" 
                                    id="workspace_name" 
                                    name="workspace_name" 
                                    class="form-input" 
                                    required
                                    value="<?= htmlspecialchars($workspace['name']) ?>"
                                >
                            </div>
                            
                            <div class="form-group">
                                <label for="workspace_description" class="form-label">Description</label>
                                <textarea 
                                    id="workspace_description" 
                                    name="workspace_description" 
                                    rows="3" 
                                    class="form-textarea"
                                    placeholder="Describe your workspace..."
                                ><?= htmlspecialchars($workspace['description'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="default_language" class="form-label">Default Content Language</label>
                                    <select id="default_language" name="default_language" class="form-select">
                                        <option value="en" <?= ($workspace['settings']['default_language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                        <option value="tr" <?= ($workspace['settings']['default_language'] ?? '') === 'tr' ? 'selected' : '' ?>>Türkçe</option>
                                        <option value="es" <?= ($workspace['settings']['default_language'] ?? '') === 'es' ? 'selected' : '' ?>>Español</option>
                                        <option value="fr" <?= ($workspace['settings']['default_language'] ?? '') === 'fr' ? 'selected' : '' ?>>Français</option>
                                        <option value="de" <?= ($workspace['settings']['default_language'] ?? '') === 'de' ? 'selected' : '' ?>>Deutsch</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="default_tone" class="form-label">Default Writing Tone</label>
                                    <select id="default_tone" name="default_tone" class="form-select">
                                        <option value="professional" <?= ($workspace['settings']['default_tone'] ?? 'professional') === 'professional' ? 'selected' : '' ?>>Professional</option>
                                        <option value="casual" <?= ($workspace['settings']['default_tone'] ?? '') === 'casual' ? 'selected' : '' ?>>Casual</option>
                                        <option value="friendly" <?= ($workspace['settings']['default_tone'] ?? '') === 'friendly' ? 'selected' : '' ?>>Friendly</option>
                                        <option value="authoritative" <?= ($workspace['settings']['default_tone'] ?? '') === 'authoritative' ? 'selected' : '' ?>>Authoritative</option>
                                        <option value="conversational" <?= ($workspace['settings']['default_tone'] ?? '') === 'conversational' ? 'selected' : '' ?>>Conversational</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Billing Tab -->
            <div id="billingTab" class="settings-tab">
                <div class="space-y-6">
                    <!-- Current Plan -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Current Plan</h3>
                            <p class="card-description">Manage your subscription and billing information.</p>
                        </div>
                        <div class="card-body">
                            <div class="plan-info">
                                <div class="plan-details">
                                    <div class="plan-name"><?= ucfirst($billing['plan'] ?? 'free') ?> Plan</div>
                                    <div class="plan-price">
                                        <?php if (($billing['plan'] ?? 'free') === 'free'): ?>
                                            $0/month
                                        <?php elseif (($billing['plan'] ?? '') === 'pro'): ?>
                                            $29/month
                                        <?php elseif (($billing['plan'] ?? '') === 'business'): ?>
                                            $99/month
                                        <?php endif; ?>
                                    </div>
                                    <div class="plan-credits">
                                        <?= number_format($user['credits']) ?> credits remaining
                                    </div>
                                </div>
                                <div class="plan-actions">
                                    <?php if (($billing['plan'] ?? 'free') === 'free'): ?>
                                        <a href="<?= View::url('/billing/upgrade') ?>" class="btn btn-primary">
                                            Upgrade Plan
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= View::url('/billing/manage') ?>" class="btn btn-secondary">
                                            Manage Subscription
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usage Stats -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Usage Statistics</h3>
                        </div>
                        <div class="card-body">
                            <div class="usage-stats">
                                <div class="usage-item">
                                    <div class="usage-label">Content Generated</div>
                                    <div class="usage-value"><?= number_format($usage['content_generated'] ?? 0) ?></div>
                                </div>
                                <div class="usage-item">
                                    <div class="usage-label">Credits Used</div>
                                    <div class="usage-value"><?= number_format($usage['credits_used'] ?? 0) ?></div>
                                </div>
                                <div class="usage-item">
                                    <div class="usage-label">API Calls</div>
                                    <div class="usage-value"><?= number_format($usage['api_calls'] ?? 0) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Integrations Tab -->
            <div id="integrationsTab" class="settings-tab">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Platform Integrations</h3>
                        <p class="card-description">Connect your favorite platforms to publish content directly.</p>
                    </div>
                    <div class="card-body">
                        <div class="integrations-list">
                            <!-- WordPress Integration -->
                            <div class="integration-item">
                                <div class="integration-info">
                                    <div class="integration-icon">
                                        <svg class="w-8 h-8 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M21.469 6.825c.84 1.537 1.318 3.3 1.318 5.175 0 3.979-2.156 7.456-5.363 9.325l3.295-9.527c.615-1.54.82-2.771.82-3.864 0-.405-.026-.78-.07-1.11m-7.981.105c.647-.03 1.232-.105 1.232-.105.582-.075.514-.93-.067-.899 0 0-1.755.135-2.88.135-1.064 0-2.85-.135-2.85-.135-.584-.031-.661.854-.078.899 0 0 .541.075 1.116.105l1.659 4.537-2.425 7.266-4.037-11.803c.649-.03 1.234-.105 1.234-.105.583-.075.516-.93-.066-.899 0 0-1.755.135-2.88.135-.202 0-.438-.008-.69-.015C4.911 2.15 8.235 0 12.001 0c2.756 0 5.27 1.08 7.186 2.915-.046-.003-.091-.009-.141-.009-1.06 0-1.812.923-1.812 1.914 0 .89.513 1.643 1.06 2.531.411.72.89 1.643.89 2.977 0 .915-.354 1.994-.821 3.479l-1.075 3.585-3.9-11.61.001.014zM12.001 24C5.382 24 0 18.618 0 12.001S5.382 0 12.001 0 24 5.383 24 12.001 18.618 24 12.001 24z"/>
                                        </svg>
                                    </div>
                                    <div class="integration-details">
                                        <div class="integration-name">WordPress</div>
                                        <div class="integration-description">Publish content directly to your WordPress site</div>
                                    </div>
                                </div>
                                <div class="integration-status">
                                    <?php if (isset($integrations['wordpress']) && $integrations['wordpress']['connected']): ?>
                                        <span class="status-badge status-connected">Connected</span>
                                        <button onclick="disconnectIntegration('wordpress')" class="btn btn-sm btn-secondary ml-2">
                                            Disconnect
                                        </button>
                                    <?php else: ?>
                                        <button onclick="connectWordPress()" class="btn btn-sm btn-primary">
                                            Connect
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Medium Integration -->
                            <div class="integration-item">
                                <div class="integration-info">
                                    <div class="integration-icon">
                                        <svg class="w-8 h-8 text-gray-800" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M13.54 12a6.8 6.8 0 01-6.77 6.82A6.8 6.8 0 010 12a6.8 6.8 0 016.77-6.82A6.8 6.8 0 0113.54 12zM20.96 12c0 3.54-1.51 6.42-3.38 6.42-1.87 0-3.39-2.88-3.39-6.42s1.52-6.42 3.39-6.42 3.38 2.88 3.38 6.42M24 12c0 3.17-.53 5.75-1.19 5.75-.66 0-1.19-2.58-1.19-5.75s.53-5.75 1.19-5.75C23.47 6.25 24 8.83 24 12z"/>
                                        </svg>
                                    </div>
                                    <div class="integration-details">
                                        <div class="integration-name">Medium</div>
                                        <div class="integration-description">Publish articles to your Medium profile</div>
                                    </div>
                                </div>
                                <div class="integration-status">
                                    <span class="status-badge status-coming-soon">Coming Soon</span>
                                </div>
                            </div>

                            <!-- LinkedIn Integration -->
                            <div class="integration-item">
                                <div class="integration-info">
                                    <div class="integration-icon">
                                        <svg class="w-8 h-8 text-blue-700" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                    </div>
                                    <div class="integration-details">
                                        <div class="integration-name">LinkedIn</div>
                                        <div class="integration-description">Share content on your LinkedIn profile</div>
                                    </div>
                                </div>
                                <div class="integration-status">
                                    <span class="status-badge status-coming-soon">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- API Tab -->
            <div id="apiTab" class="settings-tab">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">API Keys</h3>
                        <p class="card-description">Manage your API keys for programmatic access to Aurila.io.</p>
                    </div>
                    <div class="card-body">
                        <div class="api-keys-section">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-medium text-gray-900">Your API Keys</h4>
                                <button onclick="createApiKey()" class="btn btn-primary">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Create New Key
                                </button>
                            </div>
                            
                            <?php if (empty($apiKeys)): ?>
                                <div class="empty-state-small">
                                    <div class="empty-state-icon">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500">No API keys created yet. Create your first API key to get started.</p>
                                </div>
                            <?php else: ?>
                                <div class="api-keys-list">
                                    <?php foreach ($apiKeys as $key): ?>
                                        <div class="api-key-item">
                                            <div class="api-key-info">
                                                <div class="api-key-name"><?= htmlspecialchars($key['name']) ?></div>
                                                <div class="api-key-meta">
                                                    <span class="api-key-prefix"><?= substr($key['key'], 0, 8) ?>...</span>
                                                    <span class="api-key-created">Created <?= date('M j, Y', strtotime($key['created_at'])) ?></span>
                                                    <?php if ($key['last_used_at']): ?>
                                                        <span class="api-key-used">Last used <?= date('M j, Y', strtotime($key['last_used_at'])) ?></span>
                                                    <?php else: ?>
                                                        <span class="api-key-used">Never used</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="api-key-actions">
                                                <button onclick="copyApiKey('<?= $key['key'] ?>')" class="btn btn-sm btn-secondary">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                    </svg>
                                                    Copy
                                                </button>
                                                <button onclick="deleteApiKey(<?= $key['id'] ?>)" class="btn btn-sm btn-danger">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preferences Tab -->
            <div id="preferencesTab" class="settings-tab">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Preferences</h3>
                        <p class="card-description">Customize your experience and notification settings.</p>
                    </div>
                    <div class="card-body">
                        <form id="preferencesForm" action="<?= View::url('/settings/preferences') ?>" method="POST" data-ajax>
                            <?= \App\Helpers\Csrf::field() ?>
                            
                            <div class="preferences-section">
                                <h4 class="preferences-section-title">Notifications</h4>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-name">Email Notifications</div>
                                        <div class="preference-description">Receive email notifications for important updates</div>
                                    </div>
                                    <div class="preference-control">
                                        <label class="toggle">
                                            <input type="checkbox" name="email_notifications" <?= ($preferences['email_notifications'] ?? true) ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-name">Job Completion Notifications</div>
                                        <div class="preference-description">Get notified when content generation jobs complete</div>
                                    </div>
                                    <div class="preference-control">
                                        <label class="toggle">
                                            <input type="checkbox" name="job_notifications" <?= ($preferences['job_notifications'] ?? true) ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-name">Marketing Emails</div>
                                        <div class="preference-description">Receive updates about new features and tips</div>
                                    </div>
                                    <div class="preference-control">
                                        <label class="toggle">
                                            <input type="checkbox" name="marketing_emails" <?= ($preferences['marketing_emails'] ?? false) ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="preferences-section">
                                <h4 class="preferences-section-title">Interface</h4>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-name">Dark Mode</div>
                                        <div class="preference-description">Use dark theme for the interface</div>
                                    </div>
                                    <div class="preference-control">
                                        <label class="toggle">
                                            <input type="checkbox" name="dark_mode" <?= ($preferences['dark_mode'] ?? false) ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-name">Auto-save</div>
                                        <div class="preference-description">Automatically save content while editing</div>
                                    </div>
                                    <div class="preference-control">
                                        <label class="toggle">
                                            <input type="checkbox" name="auto_save" <?= ($preferences['auto_save'] ?? true) ? 'checked' : '' ?>>
                                            <span class="toggle-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    Save Preferences
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="securityTab" class="settings-tab">
                <div class="space-y-6">
                    <!-- Change Password -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Change Password</h3>
                            <p class="card-description">Update your password to keep your account secure.</p>
                        </div>
                        <div class="card-body">
                            <form id="passwordForm" action="<?= View::url('/settings/password') ?>" method="POST" data-ajax>
                                <?= \App\Helpers\Csrf::field() ?>
                                
                                <div class="form-group">
                                    <label for="current_password" class="form-label required">Current Password</label>
                                    <input 
                                        type="password" 
                                        id="current_password" 
                                        name="current_password" 
                                        class="form-input" 
                                        required
                                    >
                                </div>
                                
                                <div class="form-group">
                                    <label for="new_password" class="form-label required">New Password</label>
                                    <input 
                                        type="password" 
                                        id="new_password" 
                                        name="new_password" 
                                        class="form-input" 
                                        required
                                        minlength="8"
                                    >
                                    <p class="form-help">Password must be at least 8 characters long</p>
                                </div>
                                
                                <div class="form-group">
                                    <label for="confirm_password" class="form-label required">Confirm New Password</label>
                                    <input 
                                        type="password" 
                                        id="confirm_password" 
                                        name="confirm_password" 
                                        class="form-input" 
                                        required
                                    >
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Two-Factor Authentication -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Two-Factor Authentication</h3>
                            <p class="card-description">Add an extra layer of security to your account.</p>
                        </div>
                        <div class="card-body">
                            <div class="security-feature">
                                <div class="security-feature-info">
                                    <div class="security-feature-name">Two-Factor Authentication</div>
                                    <div class="security-feature-description">
                                        <?php if ($user['two_factor_enabled'] ?? false): ?>
                                            Two-factor authentication is enabled for your account.
                                        <?php else: ?>
                                            Secure your account with two-factor authentication using an authenticator app.
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="security-feature-action">
                                    <?php if ($user['two_factor_enabled'] ?? false): ?>
                                        <button onclick="disable2FA()" class="btn btn-secondary">
                                            Disable 2FA
                                        </button>
                                    <?php else: ?>
                                        <button onclick="enable2FA()" class="btn btn-primary">
                                            Enable 2FA
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Deletion -->
                    <div class="card border-red-200">
                        <div class="card-header">
                            <h3 class="card-title text-red-600">Danger Zone</h3>
                            <p class="card-description">Irreversible and destructive actions.</p>
                        </div>
                        <div class="card-body">
                            <div class="security-feature">
                                <div class="security-feature-info">
                                    <div class="security-feature-name text-red-600">Delete Account</div>
                                    <div class="security-feature-description">
                                        Permanently delete your account and all associated data. This action cannot be undone.
                                    </div>
                                </div>
                                <div class="security-feature-action">
                                    <button onclick="deleteAccount()" class="btn btn-danger">
                                        Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- WordPress Connection Modal -->
<div id="wordpressModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Connect WordPress</h3>
            <button class="modal-close" onclick="closeModal('wordpressModal')">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="wordpressForm" action="<?= View::url('/settings/integrations/wordpress') ?>" method="POST" data-ajax>
                <?= \App\Helpers\Csrf::field() ?>
                
                <div class="form-group">
                    <label for="wp_site_url" class="form-label required">WordPress Site URL</label>
                    <input 
                        type="url" 
                        id="wp_site_url" 
                        name="wp_site_url" 
                        class="form-input" 
                        required
                        placeholder="https://yoursite.com"
                    >
                </div>
                
                <div class="form-group">
                    <label for="wp_username" class="form-label required">Username</label>
                    <input 
                        type="text" 
                        id="wp_username" 
                        name="wp_username" 
                        class="form-input" 
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="wp_app_password" class="form-label required">Application Password</label>
                    <input 
                        type="password" 
                        id="wp_app_password" 
                        name="wp_app_password" 
                        class="form-input" 
                        required
                    >
                    <p class="form-help">
                        <a href="https://wordpress.org/support/article/application-passwords/" target="_blank" class="text-blue-600 hover:text-blue-800">
                            Learn how to create an application password
                        </a>
                    </p>
                </div>
                
                <div class="form-actions">
                    <button type="button" onclick="closeModal('wordpressModal')" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Connect WordPress
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- API Key Creation Modal -->
<div id="apiKeyModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Create API Key</h3>
            <button class="modal-close" onclick="closeModal('apiKeyModal')">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="apiKeyForm" action="<?= View::url('/settings/api/create') ?>" method="POST" data-ajax>
                <?= \App\Helpers\Csrf::field() ?>
                
                <div class="form-group">
                    <label for="api_key_name" class="form-label required">Key Name</label>
                    <input 
                        type="text" 
                        id="api_key_name" 
                        name="api_key_name" 
                        class="form-input" 
                        required
                        placeholder="e.g., My App Integration"
                    >
                    <p class="form-help">Choose a descriptive name to identify this API key</p>
                </div>
                
                <div class="form-actions">
                    <button type="button" onclick="closeModal('apiKeyModal')" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Create API Key
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.settings-container {
    padding: 2rem;
}

.page-header {
    margin-bottom: 2rem;
}

.settings-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 2rem;
}

.settings-sidebar {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    height: fit-content;
}

.settings-nav {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.settings-nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    color: #6b7280;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
}

.settings-nav-item:hover {
    background-color: #f3f4f6;
    color: #374151;
}

.settings-nav-item.active {
    background-color: #3b82f6;
    color: white;
}

.settings-content {
    min-height: 600px;
}

.settings-tab {
    display: none;
}

.settings-tab.active {
    display: block;
}

.card-description {
    color: #6b7280;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}

.plan-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 0.75rem;
    color: white;
}

.plan-name {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.plan-price {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.plan-credits {
    font-size: 0.875rem;
    opacity: 0.9;
}

.usage-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.usage-item {
    text-align: center;
}

.usage-label {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 0.5rem;
}

.usage-value {
    font-size: 2rem;
    font-weight: 700;
    color: #111827;
}

.integrations-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.integration-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    transition: all 0.2s;
}

.integration-item:hover {
    border-color: #d1d5db;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
}

.integration-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.integration-icon {
    width: 3rem;
    height: 3rem;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9fafb;
    border-radius: 0.75rem;
}

.integration-name {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.25rem;
}

.integration-description {
    color: #6b7280;
    font-size: 0.875rem;
}

.integration-status {
    display: flex;
    align-items: center;
}

.status-connected {
    background-color: #d1fae5;
    color: #065f46;
}

.status-coming-soon {
    background-color: #fef3c7;
    color: #92400e;
}

.api-keys-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.api-key-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
}

.api-key-name {
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.25rem;
}

.api-key-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.875rem;
    color: #6b7280;
}

.api-key-prefix {
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    background: #f3f4f6;
    padding: 0.125rem 0.375rem;
    border-radius: 0.25rem;
}

.api-key-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.empty-state-small {
    text-align: center;
    padding: 2rem;
}

.empty-state-small .empty-state-icon {
    margin: 0 auto 1rem;
}

.preferences-section {
    margin-bottom: 2rem;
}

.preferences-section:last-child {
    margin-bottom: 0;
}

.preferences-section-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e5e7eb;
}

.preference-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.preference-item:last-child {
    border-bottom: none;
}

.preference-name {
    font-weight: 500;
    color: #111827;
    margin-bottom: 0.25rem;
}

.preference-description {
    color: #6b7280;
    font-size: 0.875rem;
}

.toggle {
    position: relative;
    display: inline-block;
    width: 3rem;
    height: 1.5rem;
}

.toggle input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #d1d5db;
    transition: 0.3s;
    border-radius: 1.5rem;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 1.125rem;
    width: 1.125rem;
    left: 0.1875rem;
    bottom: 0.1875rem;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

.toggle input:checked + .toggle-slider {
    background-color: #3b82f6;
}

.toggle input:checked + .toggle-slider:before {
    transform: translateX(1.5rem);
}

.security-feature {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 0;
}

.security-feature-name {
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.security-feature-description {
    color: #6b7280;
    font-size: 0.875rem;
}

@media (max-width: 1024px) {
    .settings-layout {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .settings-sidebar {
        order: 2;
    }
    
    .settings-nav {
        flex-direction: row;
        overflow-x: auto;
        gap: 0.5rem;
    }
    
    .settings-nav-item {
        white-space: nowrap;
        flex-shrink: 0;
    }
}

@media (max-width: 768px) {
    .settings-container {
        padding: 1rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .plan-info {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .usage-stats {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .integration-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .integration-status {
        align-self: stretch;
        justify-content: flex-end;
    }
    
    .api-key-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .api-key-actions {
        align-self: stretch;
        justify-content: flex-end;
    }
    
    .preference-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .preference-control {
        align-self: flex-end;
    }
    
    .security-feature {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .security-feature-action {
        align-self: stretch;
    }
}
</style>

<script>
// Tab switching
document.querySelectorAll('.settings-nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetTab = this.getAttribute('data-tab');
        
        // Update navigation
        document.querySelectorAll('.settings-nav-item').forEach(nav => nav.classList.remove('active'));
        this.classList.add('active');
        
        // Update content
        document.querySelectorAll('.settings-tab').forEach(tab => tab.classList.remove('active'));
        document.getElementById(targetTab + 'Tab').classList.add('active');
        
        // Update URL hash
        window.location.hash = targetTab;
    });
});

// Handle initial hash
function handleInitialHash() {
    const hash = window.location.hash.substring(1);
    if (hash) {
        const targetNav = document.querySelector(`[data-tab="${hash}"]`);
        if (targetNav) {
            targetNav.click();
        }
    }
}

// WordPress connection
function connectWordPress() {
    openModal('wordpressModal');
}

function disconnectIntegration(type) {
    if (confirm('Are you sure you want to disconnect this integration?')) {
        fetch(`<?= View::url('/settings/integrations/') ?>${type}/disconnect`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AurilaApp.notifications.show('Integration disconnected successfully', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                AurilaApp.notifications.show(data.message || 'Failed to disconnect integration', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            AurilaApp.notifications.show('An error occurred', 'error');
        });
    }
}

// API Key management
function createApiKey() {
    openModal('apiKeyModal');
}

function copyApiKey(key) {
    navigator.clipboard.writeText(key).then(() => {
        AurilaApp.notifications.show('API key copied to clipboard', 'success');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = key;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        AurilaApp.notifications.show('API key copied to clipboard', 'success');
    });
}

function deleteApiKey(keyId) {
    if (confirm('Are you sure you want to delete this API key? This action cannot be undone.')) {
        fetch(`<?= View::url('/settings/api/') ?>${keyId}/delete`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AurilaApp.notifications.show('API key deleted successfully', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                AurilaApp.notifications.show(data.message || 'Failed to delete API key', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            AurilaApp.notifications.show('An error occurred', 'error');
        });
    }
}

// Security functions
function enable2FA() {
    fetch('<?= View::url('/settings/security/2fa/enable') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            AurilaApp.notifications.show('Two-factor authentication setup initiated. Check your email for instructions.', 'success');
        } else {
            AurilaApp.notifications.show(data.message || 'Failed to enable 2FA', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        AurilaApp.notifications.show('An error occurred', 'error');
    });
}

function disable2FA() {
    if (confirm('Are you sure you want to disable two-factor authentication? This will make your account less secure.')) {
        fetch('<?= View::url('/settings/security/2fa/disable') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AurilaApp.notifications.show('Two-factor authentication disabled', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                AurilaApp.notifications.show(data.message || 'Failed to disable 2FA', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            AurilaApp.notifications.show('An error occurred', 'error');
        });
    }
}

function deleteAccount() {
    const confirmation = prompt('This action cannot be undone. Type "DELETE" to confirm:');
    if (confirmation === 'DELETE') {
        fetch('<?= View::url('/settings/security/delete-account') ?>', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AurilaApp.notifications.show('Account deletion initiated. You will be logged out shortly.', 'success');
                setTimeout(() => window.location.href = '<?= View::url('/') ?>', 2000);
            } else {
                AurilaApp.notifications.show(data.message || 'Failed to delete account', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            AurilaApp.notifications.show('An error occurred', 'error');
        });
    }
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Password confirmation validation
document.getElementById('confirm_password')?.addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && newPassword !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    handleInitialHash();
    
    // Close modals when clicking outside
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });
    
    // Handle form submissions
    document.querySelectorAll('form[data-ajax]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            
            submitButton.disabled = true;
            submitButton.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle><path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" class="opacity-75"></path></svg>Saving...';
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    AurilaApp.notifications.show(data.message || 'Settings saved successfully', 'success');
                    
                    // Close modal if form is in a modal
                    const modal = this.closest('.modal');
                    if (modal) {
                        closeModal(modal.id);
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } else {
                    AurilaApp.notifications.show(data.message || 'Failed to save settings', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                AurilaApp.notifications.show('An error occurred while saving', 'error');
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Escape to close modals
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(modal => {
            if (modal.style.display === 'flex') {
                closeModal(modal.id);
            }
        });
    }
    
    // Ctrl/Cmd + S to save current form
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const activeTab = document.querySelector('.settings-tab.active');
        const form = activeTab?.querySelector('form');
        if (form) {
            form.dispatchEvent(new Event('submit', { bubbles: true }));
        }
    }
});
</script>