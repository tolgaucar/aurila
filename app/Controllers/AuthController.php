<?php
/**
 * Authentication Controller
 */
require_once __DIR__ . '/../Helpers/View.php';
require_once __DIR__ . '/../Helpers/Auth.php';
require_once __DIR__ . '/../Helpers/Csrf.php';
require_once __DIR__ . '/../Helpers/Validator.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Workspace.php';

class AuthController
{
    private function isAjaxRequest(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    public function loginForm(): void
    {
        if (Auth::check()) {
            View::redirect('/app');
        }
        
        View::render('auth/login', [
            'title' => 'Login - Aurila.io'
        ]);
    }
    
    public function login(): void
    {
        Csrf::requireValid();
        
        $validator = Validator::make($_POST)
            ->required('email', 'Email is required')
            ->email('email', 'Please enter a valid email')
            ->required('password', 'Password is required');
        
        if ($validator->fails()) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => $validator->errors()
                ]);
                return;
            }
            
            View::render('auth/login', [
                'title' => 'Login - Aurila.io',
                'errors' => $validator->errors(),
                'old' => $_POST
            ]);
            return;
        }
        
        $user = User::findByEmail($_POST['email']);
        
        if (!$user || !Auth::verifyPassword($_POST['password'], $user['password_hash'])) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => ['email' => 'Invalid email or password']
                ]);
                return;
            }
            
            View::render('auth/login', [
                'title' => 'Login - Aurila.io',
                'errors' => ['email' => 'Invalid email or password'],
                'old' => $_POST
            ]);
            return;
        }
        
        // Get user's first workspace
        $workspaces = User::getWorkspaces($user['id']);
        $workspaceId = !empty($workspaces) ? $workspaces[0]['id'] : null;
        
        Auth::login(array_merge($user, ['workspace_id' => $workspaceId]));
        
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'redirect' => '/app'
            ]);
            return;
        }
        
        View::redirect('/app');
    }
    
    public function registerForm(): void
    {
        if (Auth::check()) {
            View::redirect('/app');
        }
        
        View::render('auth/register', [
            'title' => 'Register - Aurila.io'
        ]);
    }
    
    public function register(): void
    {
        Csrf::requireValid();
        
        $validator = Validator::make($_POST)
            ->required('name', 'Name is required')
            ->min('name', 2, 'Name must be at least 2 characters')
            ->required('email', 'Email is required')
            ->email('email', 'Please enter a valid email')
            ->required('password', 'Password is required')
            ->min('password', 8, 'Password must be at least 8 characters')
            ->required('workspace_name', 'Workspace name is required')
            ->min('workspace_name', 2, 'Workspace name must be at least 2 characters');
        
        if ($validator->fails()) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => $validator->errors()
                ]);
                return;
            }
            
            View::render('auth/register', [
                'title' => 'Register - Aurila.io',
                'errors' => $validator->errors(),
                'old' => $_POST
            ]);
            return;
        }
        
        // Check if email already exists
        if (User::findByEmail($_POST['email'])) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => ['email' => 'Email already exists']
                ]);
                return;
            }
            
            View::render('auth/register', [
                'title' => 'Register - Aurila.io',
                'errors' => ['email' => 'Email already exists'],
                'old' => $_POST
            ]);
            return;
        }
        
        try {
            // Create user
            $userId = User::create([
                'name' => Validator::sanitize($_POST['name']),
                'email' => strtolower(trim($_POST['email'])),
                'password' => $_POST['password']
            ]);
            
            // Create workspace
            $workspaceSlug = Workspace::generateSlug($_POST['workspace_name']);
            $workspaceId = Workspace::create([
                'owner_user_id' => $userId,
                'name' => Validator::sanitize($_POST['workspace_name']),
                'slug' => $workspaceSlug
            ]);
            
            // Login user
            $user = User::find($userId);
            Auth::login(array_merge($user, ['workspace_id' => $workspaceId]));
            
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'redirect' => '/app'
                ]);
                return;
            }
            
            View::redirect('/app');
            
        } catch (Exception $e) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'errors' => ['general' => 'Registration failed. Please try again.']
                ]);
                return;
            }
            
            View::render('auth/register', [
                'title' => 'Register - Aurila.io',
                'errors' => ['general' => 'Registration failed. Please try again.'],
                'old' => $_POST
            ]);
        }
    }
    
    public function logout(): void
    {
        Auth::logout();
        View::redirect('/');
    }
}