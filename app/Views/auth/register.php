<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Create your account</h2>
            <p class="text-gray-600">Start your free trial with Aurila.io</p>
        </div>

        <!-- Registration Form -->
        <form class="mt-8 space-y-6" action="<?= View::url('/register') ?>" method="POST" data-ajax>
            <?= Csrf::field() ?>
            
            <div class="space-y-4">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input 
                        id="name" 
                        name="name" 
                        type="text" 
                        autocomplete="name" 
                        required 
                        class="form-input" 
                        placeholder="Enter your full name"
                        data-validate="required|min:2"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        autocomplete="email" 
                        required 
                        class="form-input" 
                        placeholder="Enter your email"
                        data-validate="required|email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="relative">
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            autocomplete="new-password" 
                            required 
                            class="form-input pr-10" 
                            placeholder="Create a strong password"
                            data-validate="required|min:8"
                        >
                        <button 
                            type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center" 
                            onclick="togglePassword('password')"
                        >
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2">
                        <div class="password-strength" id="passwordStrength">
                            <div class="flex gap-1 mb-2">
                                <div class="strength-bar" data-level="1"></div>
                                <div class="strength-bar" data-level="2"></div>
                                <div class="strength-bar" data-level="3"></div>
                                <div class="strength-bar" data-level="4"></div>
                            </div>
                            <p class="text-xs text-gray-500" id="strengthText">Password strength</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirm" class="form-label">Confirm Password</label>
                    <div class="relative">
                        <input 
                            id="password_confirm" 
                            name="password_confirm" 
                            type="password" 
                            autocomplete="new-password" 
                            required 
                            class="form-input pr-10" 
                            placeholder="Confirm your password"
                            data-validate="required"
                        >
                        <button 
                            type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center" 
                            onclick="togglePassword('password_confirm')"
                        >
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="workspace_name" class="form-label">Workspace Name</label>
                    <input 
                        id="workspace_name" 
                        name="workspace_name" 
                        type="text" 
                        required 
                        class="form-input" 
                        placeholder="e.g., My Company, Personal Blog"
                        data-validate="required|min:2"
                        value="<?= htmlspecialchars($_POST['workspace_name'] ?? '') ?>"
                    >
                    <p class="form-help">This will be your main workspace for content creation.</p>
                </div>
            </div>

            <!-- Terms and Privacy -->
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input 
                        id="terms" 
                        name="terms" 
                        type="checkbox" 
                        required
                        class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                        data-validate="required"
                    >
                </div>
                <div class="ml-3 text-sm">
                    <label for="terms" class="text-gray-700">
                        I agree to the 
                        <a href="#" class="text-primary hover:text-primary-dark">Terms of Service</a> 
                        and 
                        <a href="#" class="text-primary hover:text-primary-dark">Privacy Policy</a>
                    </label>
                </div>
            </div>

            <!-- Marketing Consent -->
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input 
                        id="marketing" 
                        name="marketing" 
                        type="checkbox" 
                        class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                    >
                </div>
                <div class="ml-3 text-sm">
                    <label for="marketing" class="text-gray-700">
                        Send me product updates and marketing emails (optional)
                    </label>
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn-primary w-full py-3 text-base font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Create Account
                </button>
            </div>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-gray-50 text-gray-500">Or sign up with</span>
                </div>
            </div>

            <!-- Social Registration -->
            <div class="grid grid-cols-2 gap-3">
                <button type="button" class="btn btn-secondary py-3">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Google
                </button>
                
                <button type="button" class="btn btn-secondary py-3">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Facebook
                </button>
            </div>

            <!-- Sign In Link -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Already have an account?
                    <a href="<?= View::url('/auth/login') ?>" class="font-medium text-primary hover:text-primary-dark">
                        Sign in here
                    </a>
                </p>
            </div>
        </form>

        <!-- Features Preview -->
        <div class="mt-8">
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 border border-purple-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-purple-800 mb-2">What you'll get with your free account:</h4>
                <ul class="text-xs text-purple-600 space-y-1">
                    <li class="flex items-center">
                        <svg class="w-3 h-3 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        10 AI-generated articles
                    </li>
                    <li class="flex items-center">
                        <svg class="w-3 h-3 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        SEO optimization tools
                    </li>
                    <li class="flex items-center">
                        <svg class="w-3 h-3 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        WordPress integration
                    </li>
                    <li class="flex items-center">
                        <svg class="w-3 h-3 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        14-day free trial
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>



<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
    field.setAttribute('type', type);
    
    // Toggle icon
    const button = field.nextElementSibling;
    const icon = button.querySelector('svg');
    
    if (type === 'text') {
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
        `;
    } else {
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        `;
    }
}

function checkPasswordStrength(password) {
    let strength = 0;
    let feedback = [];
    
    // Length check
    if (password.length >= 8) strength++;
    else feedback.push('At least 8 characters');
    
    // Lowercase check
    if (/[a-z]/.test(password)) strength++;
    else feedback.push('Lowercase letter');
    
    // Uppercase check
    if (/[A-Z]/.test(password)) strength++;
    else feedback.push('Uppercase letter');
    
    // Number or special character check
    if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength++;
    else feedback.push('Number or special character');
    
    return { strength, feedback };
}

function updatePasswordStrength() {
    const password = document.getElementById('password').value;
    const { strength, feedback } = checkPasswordStrength(password);
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.getElementById('strengthText');
    
    // Reset all bars
    strengthBars.forEach(bar => {
        bar.className = 'strength-bar';
    });
    
    // Activate bars based on strength
    for (let i = 0; i < strength; i++) {
        strengthBars[i].classList.add(`active-${strength}`);
    }
    
    // Update text
    const strengthLabels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const colors = ['text-red-500', 'text-orange-500', 'text-yellow-500', 'text-blue-500', 'text-green-500'];
    
    strengthText.textContent = strengthLabels[strength] || 'Password strength';
    strengthText.className = `text-xs ${colors[strength - 1] || 'text-gray-500'}`;
    
    if (feedback.length > 0 && password.length > 0) {
        strengthText.textContent += ` (Need: ${feedback.join(', ')})`;
    }
}

function validatePasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('password_confirm').value;
    const confirmField = document.getElementById('password_confirm');
    
    if (confirmPassword.length > 0) {
        if (password === confirmPassword) {
            confirmField.classList.remove('error');
            // Remove any existing error message
            const existingError = confirmField.parentNode.querySelector('.form-error');
            if (existingError) existingError.remove();
        } else {
            confirmField.classList.add('error');
            // Add error message if not exists
            let errorElement = confirmField.parentNode.querySelector('.form-error');
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.className = 'form-error';
                confirmField.parentNode.appendChild(errorElement);
            }
            errorElement.textContent = 'Passwords do not match';
        }
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('password_confirm');
    
    passwordField.addEventListener('input', function() {
        updatePasswordStrength();
        validatePasswordMatch();
    });
    
    confirmPasswordField.addEventListener('input', validatePasswordMatch);
    
    // Auto-generate workspace name from name field
    const nameField = document.getElementById('name');
    const workspaceField = document.getElementById('workspace_name');
    
    nameField.addEventListener('input', function() {
        if (!workspaceField.value || workspaceField.value === workspaceField.getAttribute('data-auto')) {
            const workspaceName = this.value ? `${this.value}'s Workspace` : '';
            workspaceField.value = workspaceName;
            workspaceField.setAttribute('data-auto', workspaceName);
        }
    });
});
</script>