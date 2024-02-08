<?php
/**
 * SEO Scoring Service
 */
class SEOScorer
{
    public function score(array $content): array
    {
        $score = 0;
        $suggestions = [];
        $maxScore = 100;
        
        // Title analysis (20 points)
        $titleScore = $this->analyzeTitle($content['title'] ?? '', $suggestions);
        $score += $titleScore;
        
        // Meta description analysis (15 points)
        $metaScore = $this->analyzeMetaDescription($content['meta_description'] ?? '', $suggestions);
        $score += $metaScore;
        
        // Content structure analysis (25 points)
        $structureScore = $this->analyzeStructure($content['markdown'] ?? '', $suggestions);
        $score += $structureScore;
        
        // Keyword analysis (20 points)
        $keywordScore = $this->analyzeKeywords($content, $suggestions);
        $score += $keywordScore;
        
        // Readability analysis (10 points)
        $readabilityScore = $this->analyzeReadability($content['markdown'] ?? '', $suggestions);
        $score += $readabilityScore;
        
        // Link analysis (10 points)
        $linkScore = $this->analyzeLinks($content['markdown'] ?? '', $suggestions);
        $score += $linkScore;
        
        return [
            'score' => min(100, round($score)),
            'suggestions' => $suggestions,
            'breakdown' => [
                'title' => $titleScore,
                'meta' => $metaScore,
                'structure' => $structureScore,
                'keywords' => $keywordScore,
                'readability' => $readabilityScore,
                'links' => $linkScore
            ]
        ];
    }
    
    private function analyzeTitle(string $title, array &$suggestions): int
    {
        $score = 0;
        $length = mb_strlen($title);
        
        if (empty($title)) {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'title',
                'message' => 'Title is missing'
            ];
            return 0;
        }
        
        // Length check (45-60 characters is optimal)
        if ($length >= 45 && $length <= 60) {
            $score += 15;
        } elseif ($length >= 30 && $length <= 70) {
            $score += 10;
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'title',
                'message' => 'Title length could be optimized (45-60 characters is ideal)'
            ];
        } else {
            $score += 5;
            $suggestions[] = [
                'type' => 'error',
                'category' => 'title',
                'message' => $length < 30 ? 'Title is too short' : 'Title is too long'
            ];
        }
        
        // Check for power words
        $powerWords = ['ultimate', 'complete', 'guide', 'best', 'top', 'how to', 'why', 'what', 'when'];
        $hasPowerWord = false;
        foreach ($powerWords as $word) {
            if (stripos($title, $word) !== false) {
                $hasPowerWord = true;
                break;
            }
        }
        
        if ($hasPowerWord) {
            $score += 5;
        } else {
            $suggestions[] = [
                'type' => 'tip',
                'category' => 'title',
                'message' => 'Consider adding power words to make your title more compelling'
            ];
        }
        
        return $score;
    }
    
    private function analyzeMetaDescription(string $meta, array &$suggestions): int
    {
        $score = 0;
        $length = mb_strlen($meta);
        
        if (empty($meta)) {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'meta',
                'message' => 'Meta description is missing'
            ];
            return 0;
        }
        
        // Length check (140-160 characters is optimal)
        if ($length >= 140 && $length <= 160) {
            $score += 15;
        } elseif ($length >= 120 && $length <= 180) {
            $score += 10;
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'meta',
                'message' => 'Meta description length could be optimized (140-160 characters is ideal)'
            ];
        } else {
            $score += 5;
            $suggestions[] = [
                'type' => 'error',
                'category' => 'meta',
                'message' => $length < 120 ? 'Meta description is too short' : 'Meta description is too long'
            ];
        }
        
        return $score;
    }
    
    private function analyzeStructure(string $markdown, array &$suggestions): int
    {
        $score = 0;
        
        if (empty($markdown)) {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'structure',
                'message' => 'Content is empty'
            ];
            return 0;
        }
        
        // H1 count (should be exactly 1)
        $h1Count = preg_match_all('/^# /m', $markdown);
        if ($h1Count === 1) {
            $score += 8;
        } else {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'structure',
                'message' => $h1Count === 0 ? 'Missing H1 heading' : 'Multiple H1 headings found'
            ];
        }
        
        // H2 count (should be 2-6)
        $h2Count = preg_match_all('/^## /m', $markdown);
        if ($h2Count >= 2 && $h2Count <= 6) {
            $score += 8;
        } elseif ($h2Count >= 1) {
            $score += 5;
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'structure',
                'message' => 'Consider using 2-6 H2 headings for better structure'
            ];
        } else {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'structure',
                'message' => 'Add H2 headings to improve content structure'
            ];
        }
        
        // Word count
        $wordCount = str_word_count(strip_tags($markdown));
        if ($wordCount >= 300) {
            $score += 9;
        } elseif ($wordCount >= 150) {
            $score += 5;
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'structure',
                'message' => 'Content could be longer for better SEO (300+ words recommended)'
            ];
        } else {
            $suggestions[] = [
                'type' => 'error',
                'category' => 'structure',
                'message' => 'Content is too short (minimum 300 words recommended)'
            ];
        }
        
        return $score;
    }
    
    private function analyzeKeywords(array $content, array &$suggestions): int
    {
        $score = 0;
        $markdown = $content['markdown'] ?? '';
        $primaryKeyword = $content['primary_keyword'] ?? '';
        
        if (empty($primaryKeyword)) {
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'keywords',
                'message' => 'No primary keyword set'
            ];
            return 5;
        }
        
        $text = strtolower(strip_tags($markdown));
        $title = strtolower($content['title'] ?? '');
        $wordCount = str_word_count($text);
        
        // Keyword in title
        if (stripos($title, $primaryKeyword) !== false) {
            $score += 5;
        } else {
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'keywords',
                'message' => 'Primary keyword not found in title'
            ];
        }
        
        // Keyword density (0.8% - 2.0% is optimal)
        $keywordCount = substr_count($text, strtolower($primaryKeyword));
        $density = $wordCount > 0 ? ($keywordCount / $wordCount) * 100 : 0;
        
        if ($density >= 0.8 && $density <= 2.0) {
            $score += 10;
        } elseif ($density >= 0.5 && $density <= 3.0) {
            $score += 7;
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'keywords',
                'message' => 'Keyword density could be optimized (0.8-2.0% is ideal)'
            ];
        } else {
            $score += 3;
            $suggestions[] = [
                'type' => 'error',
                'category' => 'keywords',
                'message' => $density < 0.5 ? 'Keyword density is too low' : 'Keyword density is too high'
            ];
        }
        
        // Keyword in first paragraph
        $paragraphs = explode("\n\n", $text);
        if (!empty($paragraphs[0]) && stripos($paragraphs[0], $primaryKeyword) !== false) {
            $score += 5;
        } else {
            $suggestions[] = [
                'type' => 'tip',
                'category' => 'keywords',
                'message' => 'Consider including primary keyword in the first paragraph'
            ];
        }
        
        return $score;
    }
    
    private function analyzeReadability(string $markdown, array &$suggestions): int
    {
        $score = 0;
        $text = strip_tags($markdown);
        
        if (empty($text)) {
            return 0;
        }
        
        // Sentence count and average length
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $sentenceCount = count($sentences);
        $wordCount = str_word_count($text);
        
        if ($sentenceCount > 0) {
            $avgWordsPerSentence = $wordCount / $sentenceCount;
            
            // Optimal: 15-20 words per sentence
            if ($avgWordsPerSentence >= 15 && $avgWordsPerSentence <= 20) {
                $score += 5;
            } elseif ($avgWordsPerSentence >= 10 && $avgWordsPerSentence <= 25) {
                $score += 3;
            } else {
                $suggestions[] = [
                    'type' => 'tip',
                    'category' => 'readability',
                    'message' => 'Consider varying sentence length for better readability'
                ];
            }
        }
        
        // Paragraph count
        $paragraphs = explode("\n\n", trim($markdown));
        $paragraphCount = count(array_filter($paragraphs));
        
        if ($paragraphCount >= 3) {
            $score += 5;
        } else {
            $suggestions[] = [
                'type' => 'tip',
                'category' => 'readability',
                'message' => 'Break content into more paragraphs for better readability'
            ];
        }
        
        return $score;
    }
    
    private function analyzeLinks(string $markdown, array &$suggestions): int
    {
        $score = 0;
        
        // Internal links (assuming relative URLs)
        $internalLinks = preg_match_all('/\[([^\]]+)\]\((?!\/\/|http)([^\)]+)\)/', $markdown);
        
        // External links
        $externalLinks = preg_match_all('/\[([^\]]+)\]\((https?:\/\/[^\)]+)\)/', $markdown);
        
        // Internal links score
        if ($internalLinks >= 2) {
            $score += 5;
        } elseif ($internalLinks >= 1) {
            $score += 3;
            $suggestions[] = [
                'type' => 'tip',
                'category' => 'links',
                'message' => 'Add more internal links to improve SEO'
            ];
        } else {
            $suggestions[] = [
                'type' => 'warning',
                'category' => 'links',
                'message' => 'Add internal links to related content'
            ];
        }
        
        // External links score
        if ($externalLinks >= 1) {
            $score += 5;
        } else {
            $suggestions[] = [
                'type' => 'tip',
                'category' => 'links',
                'message' => 'Consider adding relevant external links to authoritative sources'
            ];
        }
        
        return $score;
    }
}