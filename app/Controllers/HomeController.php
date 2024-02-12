<?php
/**
 * Home Controller - Landing Page
 */
require_once __DIR__ . '/../Helpers/View.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class HomeController
{
    public function index(): void
    {
        // Redirect to dashboard if already logged in
        if (Auth::check()) {
            View::redirect('/app');
        }

        $data = [
            'title' => 'Aurila.io - AI-Powered Content & SEO Platform',
            'features' => [
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
                    'title' => 'AI Content Generation',
                    'description' => 'Create high-quality, SEO-optimized content with advanced AI technology'
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                    'title' => 'SEO Optimization',
                    'description' => 'Analyze and optimize your content for better search engine rankings'
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
                    'title' => 'Auto-blogging',
                    'description' => 'Set up automated content generation for consistent publishing'
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>',
                    'title' => 'Platform Integration',
                    'description' => 'Seamlessly publish to WordPress, Webflow, and other platforms'
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
                    'title' => 'Team Collaboration',
                    'description' => 'Work together with your team on content creation and optimization'
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                    'title' => 'Performance Analytics',
                    'description' => 'Track content performance and SEO scores in real-time'
                ]
            ],
            'pricing' => [
                [
                    'name' => 'Free',
                    'price' => 'Free',
                    'period' => 'month',
                    'credits' => '10',
                    'features' => [
                        '10 AI-generated articles',
                        'Basic SEO analysis',
                        '1 workspace',
                        'Community support'
                    ],
                    'featured' => false
                ],
                [
                    'name' => 'Starter',
                    'price' => '$29',
                    'period' => 'month',
                    'credits' => '100',
                    'features' => [
                        '100 AI-generated articles',
                        'Advanced SEO optimization',
                        '3 workspaces',
                        'Auto-blogging',
                        'Platform integrations',
                        'Email support'
                    ],
                    'featured' => true
                ],
                [
                    'name' => 'Pro',
                    'price' => '$99',
                    'period' => 'month',
                    'credits' => '500',
                    'features' => [
                        '500 AI-generated articles',
                        'Premium SEO tools',
                        'Unlimited workspaces',
                        'Priority support',
                        'Custom integrations',
                        'Advanced analytics'
                    ],
                    'featured' => false
                ]
            ]
        ];

        View::render('home', $data);
    }
}