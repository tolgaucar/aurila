<?php
/**
 * View Helper for Template Rendering
 */
class View
{
    private static string $viewPath = __DIR__ . '/../Views/';
    private static array $data = [];
    
    public static function render(string $template, array $data = [], string $layout = 'layouts/app'): void
    {
        self::$data = array_merge(self::$data, $data);
        
        // Extract variables for use in template
        extract(self::$data);
        
        $templateFile = self::$viewPath . $template . '.php';
        
        if (!file_exists($templateFile)) {
            throw new Exception("Template not found: {$templateFile}");
        }
        
        if ($layout) {
            $layoutFile = self::$viewPath . $layout . '.php';
            if (file_exists($layoutFile)) {
                // Capture template content
                ob_start();
                include $templateFile;
                $content = ob_get_clean();
                
                // Include layout with content
                include $layoutFile;
            } else {
                include $templateFile;
            }
        } else {
            include $templateFile;
        }
    }
    
    public static function share(string $key, mixed $value): void
    {
        self::$data[$key] = $value;
    }
    
    public static function escape(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    public static function asset(string $path): string
    {
        return '/assets/' . ltrim($path, '/');
    }
    
    public static function url(string $path = ''): string
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return $protocol . '://' . $host . '/' . ltrim($path, '/');
    }
    
    public static function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
    
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    public static function formatDate(string $date): string
    {
        return date('d.m.Y H:i', strtotime($date));
    }
    
    public static function timeAgo(string $date): string
    {
        $time = time() - strtotime($date);
        
        if ($time < 60) return 'az önce';
        if ($time < 3600) return floor($time/60) . ' dakika önce';
        if ($time < 86400) return floor($time/3600) . ' saat önce';
        if ($time < 2592000) return floor($time/86400) . ' gün önce';
        
        return date('d.m.Y', strtotime($date));
    }
}