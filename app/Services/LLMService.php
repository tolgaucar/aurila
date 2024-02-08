<?php
/**
 * LLM Service - AI Content Generation
 */
require_once __DIR__ . '/../Helpers/Env.php';

class LLMService
{
    private string $provider;
    private string $apiKey;
    private string $baseUrl;
    
    public function __construct()
    {
        $this->provider = Env::get('DEFAULT_LLM_PROVIDER', 'gemini');
        
        if ($this->provider === 'openai') {
            $this->apiKey = Env::get('OPENAI_API_KEY');
            $this->baseUrl = Env::get('OPENAI_BASE_URL', 'https://api.openai.com/v1');
        } elseif ($this->provider === 'anthropic') {
            $this->apiKey = Env::get('ANTHROPIC_API_KEY');
            $this->baseUrl = Env::get('ANTHROPIC_BASE_URL', 'https://api.anthropic.com/v1');
        } elseif ($this->provider === 'gemini') {
            $this->apiKey = Env::get('GEMINI_API_KEY');
            $this->baseUrl = Env::get('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta');
        } else {
            throw new Exception('Unsupported LLM provider: ' . $this->provider);
        }
        
        if (empty($this->apiKey)) {
            throw new Exception('LLM API key not configured');
        }
    }
    
    public function generateOutline(array $params): array
    {
        $prompt = $this->buildOutlinePrompt($params);
        $response = $this->makeRequest($prompt, 1000);
        
        return $this->parseOutlineResponse($response);
    }
    
    public function writeSection(string $outline, string $section, array $params): string
    {
        $prompt = $this->buildSectionPrompt($outline, $section, $params);
        $response = $this->makeRequest($prompt, 2000);
        
        return $this->cleanResponse($response);
    }
    
    public function composeArticle(array $params): array
    {
        $prompt = $this->buildArticlePrompt($params);
        $maxTokens = $this->getMaxTokensForLength($params['length'] ?? 'medium');
        $response = $this->makeRequest($prompt, $maxTokens);
        
        return $this->parseArticleResponse($response, $params);
    }
    
    public function optimizeArticle(string $content, array $params): array
    {
        $prompt = $this->buildOptimizationPrompt($content, $params);
        $response = $this->makeRequest($prompt, 3000);
        
        return $this->parseArticleResponse($response, $params);
    }
    
    public function writeMeta(string $content, array $params): array
    {
        $prompt = $this->buildMetaPrompt($content, $params);
        $response = $this->makeRequest($prompt, 500);
        
        return $this->parseMetaResponse($response);
    }
    
    public function writeFAQ(string $content, array $params): string
    {
        $prompt = $this->buildFAQPrompt($content, $params);
        $response = $this->makeRequest($prompt, 1500);
        
        return $this->cleanResponse($response);
    }
    
    private function buildOutlinePrompt(array $params): string
    {
        $language = $params['language'] ?? 'en';
        $topic = $params['topic'];
        $keywords = implode(', ', $params['keywords'] ?? []);
        $tone = $params['tone'] ?? 'professional';
        
        $languageInstructions = [
            'tr' => 'Türkçe olarak yaz',
            'en' => 'Write in English',
            'de' => 'Schreibe auf Deutsch',
            'fr' => 'Écris en français',
            'es' => 'Escribe en español'
        ];
        
        $langInstruction = $languageInstructions[$language] ?? $languageInstructions['en'];
        
        return "Create a detailed article outline for the topic: '{$topic}'

Requirements:
- {$langInstruction}
- Tone: {$tone}
- Target keywords: {$keywords}
- Include 5-8 main sections
- Each section should have 2-3 subsections
- Focus on SEO-friendly structure

Format the response as a numbered list with clear headings and subheadings.";
    }
    
    private function buildSectionPrompt(string $outline, string $section, array $params): string
    {
        $language = $params['language'] ?? 'en';
        $tone = $params['tone'] ?? 'professional';
        $keywords = implode(', ', $params['keywords'] ?? []);
        
        return "Based on this article outline:\n{$outline}\n\nWrite a detailed section for: '{$section}'\n\nRequirements:\n- Language: {$language}\n- Tone: {$tone}\n- Include keywords: {$keywords}\n- 200-400 words\n- Use markdown formatting\n- Include relevant examples";
    }
    
    private function buildArticlePrompt(array $params): string
    {
        $topic = $params['topic'];
        $language = $params['language'] ?? 'en';
        $keywords = implode(', ', $params['keywords'] ?? []);
        $tone = $params['tone'] ?? 'professional';
        $length = $params['length'] ?? 'medium';
        
        $lengthInstructions = [
            'short' => '500-800 words',
            'medium' => '800-1500 words',
            'long' => '1500-3000 words'
        ];
        
        $wordCount = $lengthInstructions[$length] ?? $lengthInstructions['medium'];
        
        $languageInstructions = [
            'tr' => 'Türkçe olarak yaz',
            'en' => 'Write in English',
            'de' => 'Schreibe auf Deutsch',
            'fr' => 'Écris en français',
            'es' => 'Escribe en español'
        ];
        
        $langInstruction = $languageInstructions[$language] ?? $languageInstructions['en'];
        
        return "Write a comprehensive article about: '{$topic}'

Requirements:
- {$langInstruction}
- Length: {$wordCount}
- Tone: {$tone}
- Target keywords: {$keywords}
- Use markdown formatting
- Include H1, H2, and H3 headings
- Add relevant examples and actionable insights
- Optimize for SEO
- Include introduction and conclusion

Structure:
1. Compelling introduction
2. 4-6 main sections with subheadings
3. Practical examples
4. Strong conclusion with call-to-action

Format the entire response in markdown.";
    }
    
    private function buildOptimizationPrompt(string $content, array $params): string
    {
        $targetKeywords = $params['target_keywords'] ?? '';
        $optimizationType = $params['optimization_type'] ?? 'seo';
        
        return "Optimize this content for better SEO performance:\n\n{$content}\n\nOptimization requirements:\n- Target keywords: {$targetKeywords}\n- Optimization type: {$optimizationType}\n- Improve keyword density\n- Enhance readability\n- Add relevant subheadings\n- Include FAQ section if appropriate\n- Maintain original tone and style\n\nReturn the optimized content in markdown format.";
    }
    
    private function buildMetaPrompt(string $content, array $params): string
    {
        $primaryKeyword = $params['primary_keyword'] ?? '';
        $language = $params['language'] ?? 'en';
        
        return "Based on this content, create SEO-optimized meta tags:\n\n{$content}\n\nRequirements:\n- Language: {$language}\n- Primary keyword: {$primaryKeyword}\n- Title: 45-60 characters\n- Description: 140-160 characters\n- Both should be compelling and include the primary keyword\n\nFormat:\nTitle: [your title]\nDescription: [your description]";
    }
    
    private function buildFAQPrompt(string $content, array $params): string
    {
        $language = $params['language'] ?? 'en';
        
        return "Based on this content, create a relevant FAQ section with 5-8 questions and answers:\n\n{$content}\n\nRequirements:\n- Language: {$language}\n- Questions should be commonly asked about this topic\n- Answers should be concise but informative\n- Use markdown formatting\n- Include relevant keywords naturally\n\nFormat as:\n## Frequently Asked Questions\n\n### Question 1?\nAnswer...\n\n### Question 2?\nAnswer...";
    }
    
    private function makeRequest(string $prompt, int $maxTokens): string
    {
        if ($this->provider === 'openai') {
            return $this->makeOpenAIRequest($prompt, $maxTokens);
        } elseif ($this->provider === 'anthropic') {
            return $this->makeAnthropicRequest($prompt, $maxTokens);
        } elseif ($this->provider === 'gemini') {
            return $this->makeGeminiRequest($prompt, $maxTokens);
        }
        
        throw new Exception('Unsupported provider');
    }
    
    private function makeOpenAIRequest(string $prompt, int $maxTokens): string
    {
        $data = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a professional content writer and SEO expert.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => $maxTokens,
            'temperature' => 0.7
        ];
        
        $response = $this->httpRequest($this->baseUrl . '/chat/completions', $data, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        
        $result = json_decode($response, true);
        
        if (isset($result['error'])) {
            throw new Exception('OpenAI API error: ' . $result['error']['message']);
        }
        
        return $result['choices'][0]['message']['content'] ?? '';
    }
    
    private function makeAnthropicRequest(string $prompt, int $maxTokens): string
    {
        $data = [
            'model' => 'claude-3-sonnet-20240229',
            'max_tokens' => $maxTokens,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ]
        ];
        
        $response = $this->httpRequest($this->baseUrl . '/messages', $data, [
            'x-api-key: ' . $this->apiKey,
            'Content-Type: application/json',
            'anthropic-version: 2023-06-01'
        ]);
        
        $result = json_decode($response, true);
        
        if (isset($result['error'])) {
            throw new Exception('Anthropic API error: ' . $result['error']['message']);
        }
        
        return $result['content'][0]['text'] ?? '';
    }
    
    private function makeGeminiRequest(string $prompt, int $maxTokens): string
    {
        $model = Env::get('GEMINI_MODEL', 'gemini-1.5-flash');
        
        $data = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'maxOutputTokens' => $maxTokens,
                'temperature' => 0.7,
                'topP' => 0.8,
                'topK' => 40
            ]
        ];
        
        $url = $this->baseUrl . '/models/' . $model . ':generateContent?key=' . $this->apiKey;
        
        $response = $this->httpRequest($url, $data, [
            'Content-Type: application/json'
        ]);
        
        $result = json_decode($response, true);
        
        if (isset($result['error'])) {
            throw new Exception('Gemini API error: ' . $result['error']['message']);
        }
        
        return $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }
    
    private function httpRequest(string $url, array $data, array $headers): string
    {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_SSL_VERIFYPEER => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception('HTTP request failed: ' . $error);
        }
        
        if ($httpCode >= 400) {
            throw new Exception('HTTP error: ' . $httpCode . ' - ' . $response);
        }
        
        return $response;
    }
    
    private function parseOutlineResponse(string $response): array
    {
        $lines = explode("\n", trim($response));
        $outline = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && (preg_match('/^\d+\./', $line) || preg_match('/^[#-]/', $line))) {
                $outline[] = $line;
            }
        }
        
        return $outline;
    }
    
    private function parseArticleResponse(string $response, array $params): array
    {
        $content = $this->cleanResponse($response);
        
        // Extract title (first H1)
        $title = '';
        if (preg_match('/^# (.+)$/m', $content, $matches)) {
            $title = trim($matches[1]);
        }
        
        // Generate slug
        $slug = $this->generateSlug($title ?: $params['topic']);
        
        return [
            'title' => $title ?: $params['topic'],
            'slug' => $slug,
            'markdown' => $content,
            'html' => $this->markdownToHtml($content),
            'primary_keyword' => $params['keywords'][0] ?? '',
            'language' => $params['language'] ?? 'en'
        ];
    }
    
    private function parseMetaResponse(string $response): array
    {
        $meta = ['title' => '', 'description' => ''];
        
        if (preg_match('/Title:\s*(.+)$/m', $response, $matches)) {
            $meta['title'] = trim($matches[1]);
        }
        
        if (preg_match('/Description:\s*(.+)$/m', $response, $matches)) {
            $meta['description'] = trim($matches[1]);
        }
        
        return $meta;
    }
    
    private function cleanResponse(string $response): string
    {
        // Remove any unwanted prefixes or suffixes
        $response = trim($response);
        
        // Remove markdown code block markers if present
        $response = preg_replace('/^```[a-z]*\n/', '', $response);
        $response = preg_replace('/\n```$/', '', $response);
        
        return trim($response);
    }
    
    private function generateSlug(string $title): string
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
    
    private function markdownToHtml(string $markdown): string
    {
        // Basic markdown to HTML conversion
        $html = $markdown;
        
        // Headers
        $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);
        
        // Bold and italic
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
        
        // Links
        $html = preg_replace('/\[([^\]]+)\]\(([^\)]+)\)/', '<a href="$2">$1</a>', $html);
        
        // Lists
        $html = preg_replace('/^- (.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $html);
        
        // Line breaks
        $html = nl2br($html);
        
        return $html;
    }
    
    private function getMaxTokensForLength(string $length): int
    {
        $tokens = [
            'short' => 1500,
            'medium' => 2500,
            'long' => 4000
        ];
        
        return $tokens[$length] ?? $tokens['medium'];
    }
    
    public function estimateCost(string $jobType, array $params): int
    {
        // Estimate token usage and return credit cost
        $baseCosts = [
            'generate' => 2,
            'optimize' => 1,
            'meta' => 1,
            'faq' => 1
        ];
        
        $lengthMultiplier = [
            'short' => 1,
            'medium' => 1.5,
            'long' => 2
        ];
        
        $baseCost = $baseCosts[$jobType] ?? 1;
        $multiplier = $lengthMultiplier[$params['length'] ?? 'medium'] ?? 1;
        
        return (int) ceil($baseCost * $multiplier);
    }
}