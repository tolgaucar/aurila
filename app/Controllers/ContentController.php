<?php
/**
 * Content Controller
 */
require_once __DIR__ . '/../Helpers/View.php';
require_once __DIR__ . '/../Helpers/Auth.php';
require_once __DIR__ . '/../Helpers/Csrf.php';
require_once __DIR__ . '/../Helpers/Validator.php';
require_once __DIR__ . '/../Models/Content.php';
require_once __DIR__ . '/../Models/Job.php';
require_once __DIR__ . '/../Models/Billing.php';
require_once __DIR__ . '/../Services/SEOScorer.php';

class ContentController
{
    public function index(): void
    {
        Auth::requireWorkspace();
        
        $workspaceId = Auth::workspaceId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $content = Content::findByWorkspace($workspaceId, $limit, $offset);
        
        View::render('content/index', [
            'title' => 'Content - Aurila.io',
            'content' => $content,
            'current_page' => $page
        ]);
    }
    
    public function newForm(): void
    {
        Auth::requireWorkspace();
        
        $workspaceId = Auth::workspaceId();
        
        // Check if user has credits
        if (!Billing::hasCredits($workspaceId, 2)) {
            View::render('content/no-credits', [
                'title' => 'Insufficient Credits - Aurila.io'
            ]);
            return;
        }
        
        View::render('content/new', [
            'title' => 'Create New Content - Aurila.io',
            'languages' => [
                'tr' => 'Türkçe',
                'en' => 'English',
                'de' => 'Deutsch',
                'fr' => 'Français',
                'es' => 'Español'
            ],
            'tones' => [
                'professional' => 'Professional',
                'casual' => 'Casual',
                'friendly' => 'Friendly',
                'authoritative' => 'Authoritative',
                'conversational' => 'Conversational'
            ],
            'lengths' => [
                'short' => 'Short (500-800 words)',
                'medium' => 'Medium (800-1500 words)',
                'long' => 'Long (1500-3000 words)'
            ]
        ]);
    }
    
    public function generate(): void
    {
        Auth::requireWorkspace();
        Csrf::requireValid();
        
        $workspaceId = Auth::workspaceId();
        
        $validator = Validator::make($_POST)
            ->required('topic', 'Topic is required')
            ->min('topic', 10, 'Topic must be at least 10 characters')
            ->required('language', 'Language is required')
            ->in('language', ['tr', 'en', 'de', 'fr', 'es'])
            ->required('tone', 'Tone is required')
            ->in('tone', ['professional', 'casual', 'friendly', 'authoritative', 'conversational'])
            ->required('length', 'Length is required')
            ->in('length', ['short', 'medium', 'long']);
        
        if ($validator->fails()) {
            View::json(['error' => $validator->firstError()], 400);
        }
        
        // Check credits
        $creditCost = Billing::getCreditCost('generate');
        if (!Billing::hasCredits($workspaceId, $creditCost)) {
            View::json(['error' => 'Insufficient credits'], 400);
        }
        
        // Parse keywords
        $keywords = [];
        if (!empty($_POST['keywords'])) {
            $keywords = array_map('trim', explode(',', $_POST['keywords']));
            $keywords = array_filter($keywords);
        }
        
        try {
            // Create job
            $jobId = Job::createContentGeneration($workspaceId, [
                'topic' => Validator::sanitize($_POST['topic']),
                'language' => $_POST['language'],
                'keywords' => $keywords,
                'tone' => $_POST['tone'],
                'length' => $_POST['length']
            ]);
            
            View::json([
                'success' => true,
                'job_id' => $jobId,
                'message' => 'Content generation started. You will be notified when it\'s ready.'
            ]);
            
        } catch (Exception $e) {
            View::json(['error' => 'Failed to start content generation'], 500);
        }
    }
    
    public function edit(int $id): void
    {
        Auth::requireWorkspace();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::redirect('/app/content');
        }
        
        View::render('content/edit', [
            'title' => 'Edit Content - Aurila.io',
            'content' => $content,
            'word_count' => Content::getWordCount($content['markdown'] ?? ''),
            'reading_time' => Content::getReadingTime($content['markdown'] ?? '')
        ]);
    }
    
    public function update(int $id): void
    {
        Auth::requireWorkspace();
        Csrf::requireValid();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::json(['error' => 'Content not found'], 404);
        }
        
        $validator = Validator::make($_POST)
            ->required('title', 'Title is required')
            ->max('title', 200, 'Title is too long')
            ->required('markdown', 'Content is required');
        
        if ($validator->fails()) {
            View::json(['error' => $validator->firstError()], 400);
        }
        
        try {
            $updateData = [
                'title' => Validator::sanitize($_POST['title']),
                'markdown' => $_POST['markdown'],
                'html' => Content::markdownToHtml($_POST['markdown'])
            ];
            
            if (!empty($_POST['meta_title'])) {
                $updateData['meta_title'] = Validator::sanitize($_POST['meta_title']);
            }
            
            if (!empty($_POST['meta_description'])) {
                $updateData['meta_description'] = Validator::sanitize($_POST['meta_description']);
            }
            
            if (!empty($_POST['primary_keyword'])) {
                $updateData['primary_keyword'] = Validator::sanitize($_POST['primary_keyword']);
            }
            
            Content::update($id, $updateData);
            
            View::json(['success' => true, 'message' => 'Content updated successfully']);
            
        } catch (Exception $e) {
            View::json(['error' => 'Failed to update content'], 500);
        }
    }
    
    public function score(int $id): void
    {
        Auth::requireWorkspace();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::json(['error' => 'Content not found'], 404);
        }
        
        try {
            $scorer = new SEOScorer();
            $result = $scorer->score($content);
            
            // Update content score
            Content::updateScore($id, $result['score']);
            
            View::json([
                'success' => true,
                'score' => $result['score'],
                'suggestions' => $result['suggestions']
            ]);
            
        } catch (Exception $e) {
            View::json(['error' => 'Failed to score content'], 500);
        }
    }
    
    public function optimize(int $id): void
    {
        Auth::requireWorkspace();
        Csrf::requireValid();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::json(['error' => 'Content not found'], 404);
        }
        
        // Check credits
        $creditCost = Billing::getCreditCost('optimize');
        if (!Billing::hasCredits($workspaceId, $creditCost)) {
            View::json(['error' => 'Insufficient credits'], 400);
        }
        
        try {
            $jobId = Job::createContentOptimization($workspaceId, $id, [
                'target_keywords' => $_POST['target_keywords'] ?? '',
                'optimization_type' => $_POST['optimization_type'] ?? 'seo'
            ]);
            
            View::json([
                'success' => true,
                'job_id' => $jobId,
                'message' => 'Content optimization started'
            ]);
            
        } catch (Exception $e) {
            View::json(['error' => 'Failed to start optimization'], 500);
        }
    }
    
    public function publish(int $id): void
    {
        Auth::requireWorkspace();
        Csrf::requireValid();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::json(['error' => 'Content not found'], 404);
        }
        
        try {
            $jobId = Job::createContentPublish($workspaceId, $id, [
                'platform' => $_POST['platform'] ?? 'wordpress',
                'schedule_at' => $_POST['schedule_at'] ?? null
            ]);
            
            View::json([
                'success' => true,
                'job_id' => $jobId,
                'message' => 'Content publishing started'
            ]);
            
        } catch (Exception $e) {
            View::json(['error' => 'Failed to start publishing'], 500);
        }
    }
    
    public function delete(int $id): void
    {
        Auth::requireWorkspace();
        Csrf::requireValid();
        
        $workspaceId = Auth::workspaceId();
        $content = Content::find($id);
        
        if (!$content || $content['workspace_id'] !== $workspaceId) {
            View::json(['error' => 'Content not found'], 404);
        }
        
        // Check permissions
        if (!User::canPerformAction(Auth::id(), $workspaceId, 'delete')) {
            View::json(['error' => 'Permission denied'], 403);
        }
        
        try {
            Content::delete($id);
            View::json(['success' => true, 'message' => 'Content deleted successfully']);
        } catch (Exception $e) {
            View::json(['error' => 'Failed to delete content'], 500);
        }
    }
}