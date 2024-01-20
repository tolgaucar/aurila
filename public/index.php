<?php
/**
 * Aurila.io - Content & SEO SaaS Platform
 * Front Controller
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/Helpers/Auth.php';
require_once __DIR__ . '/../app/Helpers/Csrf.php';

// Initialize environment
Env::load(__DIR__ . '/../.env');

// Start session
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => Env::get('APP_ENV') === 'production',
    'cookie_samesite' => 'Strict'
]);

// Initialize CSRF protection
Csrf::init();

// Initialize router
$router = new Router();

// Public routes
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Protected app routes
$router->get('/app', 'DashboardController@index');
$router->get('/app/content/new', 'ContentController@newForm');
$router->post('/app/content/generate', 'ContentController@generate');
$router->get('/app/content/{id}', 'ContentController@edit');
$router->post('/app/content/{id}/score', 'ContentController@score');
$router->post('/app/content/{id}/optimize', 'ContentController@optimize');
$router->post('/app/content/{id}/publish', 'ContentController@publish');
$router->get('/app/autoblog', 'AutoblogController@index');
$router->post('/app/autoblog/run', 'AutoblogController@run');
$router->get('/app/integrations', 'IntegrationsController@index');
$router->get('/app/billing', 'BillingController@index');

// API routes
$router->post('/api/content/preview', 'ApiController@preview');
$router->get('/api/jobs/{id}/status', 'ApiController@jobStatus');

// Handle the request
try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Exception $e) {
    http_response_code(500);
    if (Env::get('APP_ENV') === 'dev') {
        echo '<pre>' . $e->getMessage() . "\n" . $e->getTraceAsString() . '</pre>';
    } else {
        echo 'Internal Server Error';
    }
}