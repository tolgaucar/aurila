/**
 * Aurila.io - Modern JavaScript Framework
 * Vanilla JS with modern features for SPA-like experience
 */

class AurilaApp {
    constructor() {
        this.init();
        this.bindEvents();
        this.initComponents();
    }

    init() {
        // Initialize CSRF token
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Initialize notification system
        this.notifications = new NotificationSystem();
        
        // Initialize modal system
        this.modal = new ModalSystem();
        
        // Initialize form validation
        this.validator = new FormValidator();
        
        // Initialize auto-save
        this.autoSave = new AutoSave();
        
        // Initialize sidebar
        this.sidebar = new Sidebar();
        
        // Initialize tooltips
        this.tooltips = new TooltipSystem();
        
        console.log('Aurila.io initialized');
    }

    bindEvents() {
        // Handle all form submissions
        document.addEventListener('submit', this.handleFormSubmit.bind(this));
        
        // Handle AJAX links
        document.addEventListener('click', this.handleAjaxClick.bind(this));
        
        // Handle keyboard shortcuts
        document.addEventListener('keydown', this.handleKeyboardShortcuts.bind(this));
        
        // Handle window resize
        window.addEventListener('resize', this.handleResize.bind(this));
        
        // Handle page visibility change
        document.addEventListener('visibilitychange', this.handleVisibilityChange.bind(this));
    }

    initComponents() {
        // Initialize all components
        this.initTabs();
        this.initDropdowns();
        this.initMarkdownEditor();
        this.initDataTables();
        this.initCharts();
        this.initFileUploads();
    }

    async handleFormSubmit(e) {
        const form = e.target;
        if (!form.matches('form[data-ajax]')) return;
        
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn?.textContent;
        
        try {
            // Show loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="loading"></span> Processing...';
            }
            
            // Validate form
            if (!this.validator.validateForm(form)) {
                return;
            }
            
            // Prepare form data
            const formData = new FormData(form);
            if (this.csrfToken) {
                formData.append('csrf_token', this.csrfToken);
            }
            
            // Submit form
            const response = await fetch(form.action, {
                method: form.method || 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            let result;
            try {
                result = await response.json();
            } catch (parseError) {
                console.error('JSON parse error:', parseError);
                console.error('Response text:', await response.text());
                this.notifications.show('Sunucudan geçersiz yanıt alındı. Lütfen tekrar deneyin.', 'error');
                return;
            }
            
            if (result.success) {
                this.notifications.show(result.message || 'İşlem başarılı!', 'success');
                
                // Handle redirect
                if (result.redirect) {
                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1000);
                }
                
                // Handle form reset
                if (result.reset) {
                    form.reset();
                }
                
                // Handle custom callback
                if (result.callback && window[result.callback]) {
                    window[result.callback](result.data);
                }
            } else {
                this.notifications.show(result.message || 'Bir hata oluştu. Lütfen tekrar deneyin.', 'error');
                
                // Show field errors
                if (result.errors) {
                    this.validator.showErrors(form, result.errors);
                }
            }
        } catch (error) {
            console.error('Form submission error:', error);
            this.notifications.show('Ağ hatası oluştu. İnternet bağlantınızı kontrol edin.', 'error');
        } finally {
            // Reset button state
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    }

    async handleAjaxClick(e) {
        const link = e.target.closest('a[data-ajax]');
        if (!link) return;
        
        e.preventDefault();
        
        try {
            const response = await fetch(link.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.notifications.show(result.message || 'Success!', 'success');
                
                if (result.redirect) {
                    window.location.href = result.redirect;
                }
                
                if (result.reload) {
                    window.location.reload();
                }
            } else {
                this.notifications.show(result.message || 'An error occurred', 'error');
            }
        } catch (error) {
            console.error('AJAX request error:', error);
            this.notifications.show('Network error occurred', 'error');
        }
    }

    handleKeyboardShortcuts(e) {
        // Ctrl/Cmd + S for save
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const saveBtn = document.querySelector('button[data-shortcut="save"]');
            if (saveBtn) saveBtn.click();
        }
        
        // Ctrl/Cmd + N for new
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const newBtn = document.querySelector('a[data-shortcut="new"]');
            if (newBtn) newBtn.click();
        }
        
        // Escape to close modals
        if (e.key === 'Escape') {
            this.modal.closeAll();
        }
    }

    handleResize() {
        this.sidebar.handleResize();
    }

    handleVisibilityChange() {
        if (document.hidden) {
            this.autoSave.pause();
        } else {
            this.autoSave.resume();
        }
    }

    initTabs() {
        document.querySelectorAll('[data-tabs]').forEach(tabContainer => {
            new TabSystem(tabContainer);
        });
    }

    initDropdowns() {
        document.querySelectorAll('[data-dropdown]').forEach(dropdown => {
            new DropdownSystem(dropdown);
        });
    }

    initMarkdownEditor() {
        document.querySelectorAll('[data-markdown-editor]').forEach(editor => {
            new MarkdownEditor(editor);
        });
    }

    initDataTables() {
        document.querySelectorAll('[data-table]').forEach(table => {
            new DataTable(table);
        });
    }

    initCharts() {
        document.querySelectorAll('[data-chart]').forEach(chart => {
            new ChartSystem(chart);
        });
    }

    initFileUploads() {
        document.querySelectorAll('[data-file-upload]').forEach(upload => {
            new FileUpload(upload);
        });
    }
}

// Notification System
class NotificationSystem {
    constructor() {
        this.container = this.createContainer();
    }

    createContainer() {
        const container = document.createElement('div');
        container.className = 'notification-container fixed top-4 right-4 z-50';
        document.body.appendChild(container);
        return container;
    }

    show(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} mb-2 shadow-lg`;
        notification.style.cssText = 'animation: slideInRight 0.3s ease-out;';
        notification.innerHTML = `
            <div class="flex items-center justify-between">
                <span>${message}</span>
                <button class="ml-4 text-lg" onclick="this.parentElement.parentElement.remove()">&times;</button>
            </div>
        `;
        
        this.container.appendChild(notification);
        
        if (duration > 0) {
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }, duration);
        }
    }
}

// Modal System
class ModalSystem {
    constructor() {
        this.activeModals = [];
        this.bindEvents();
    }

    bindEvents() {
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-modal-target]');
            if (trigger) {
                e.preventDefault();
                const targetId = trigger.getAttribute('data-modal-target');
                this.open(targetId);
            }
            
            const close = e.target.closest('[data-modal-close]');
            if (close) {
                e.preventDefault();
                this.close(close.closest('.modal'));
            }
        });
    }

    open(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        this.activeModals.push(modal);
        document.body.style.overflow = 'hidden';
    }

    close(modal) {
        if (!modal) return;
        
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        this.activeModals = this.activeModals.filter(m => m !== modal);
        
        if (this.activeModals.length === 0) {
            document.body.style.overflow = '';
        }
    }

    closeAll() {
        this.activeModals.forEach(modal => this.close(modal));
    }
}

// Form Validator
class FormValidator {
    validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('[data-validate]');
        
        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    validateField(field) {
        const rules = field.getAttribute('data-validate').split('|');
        const value = field.value.trim();
        
        for (const rule of rules) {
            const [ruleName, ruleValue] = rule.split(':');
            
            if (!this.applyRule(ruleName, value, ruleValue)) {
                this.showFieldError(field, this.getErrorMessage(ruleName, ruleValue));
                return false;
            }
        }
        
        this.clearFieldError(field);
        return true;
    }

    applyRule(rule, value, ruleValue) {
        switch (rule) {
            case 'required':
                return value.length > 0;
            case 'email':
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
            case 'min':
                return value.length >= parseInt(ruleValue);
            case 'max':
                return value.length <= parseInt(ruleValue);
            case 'numeric':
                return /^\d+$/.test(value);
            default:
                return true;
        }
    }

    getErrorMessage(rule, ruleValue) {
        const messages = {
            required: 'This field is required',
            email: 'Please enter a valid email address',
            min: `Minimum ${ruleValue} characters required`,
            max: `Maximum ${ruleValue} characters allowed`,
            numeric: 'Please enter numbers only'
        };
        
        return messages[rule] || 'Invalid input';
    }

    showFieldError(field, message) {
        field.classList.add('error');
        
        let errorElement = field.parentNode.querySelector('.form-error');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'form-error';
            field.parentNode.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('error');
        const errorElement = field.parentNode.querySelector('.form-error');
        if (errorElement) {
            errorElement.remove();
        }
    }

    showErrors(form, errors) {
        Object.keys(errors).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                this.showFieldError(field, errors[fieldName]);
            }
        });
    }
}

// Auto Save System
class AutoSave {
    constructor() {
        this.interval = null;
        this.delay = 30000; // 30 seconds
        this.forms = new Map();
        this.init();
    }

    init() {
        document.querySelectorAll('[data-autosave]').forEach(form => {
            this.registerForm(form);
        });
    }

    registerForm(form) {
        const formId = form.id || `form_${Date.now()}`;
        this.forms.set(formId, {
            form,
            lastSaved: Date.now(),
            isDirty: false
        });
        
        form.addEventListener('input', () => {
            this.forms.get(formId).isDirty = true;
        });
    }

    start() {
        if (this.interval) return;
        
        this.interval = setInterval(() => {
            this.saveAll();
        }, this.delay);
    }

    stop() {
        if (this.interval) {
            clearInterval(this.interval);
            this.interval = null;
        }
    }

    pause() {
        this.stop();
    }

    resume() {
        this.start();
    }

    async saveAll() {
        for (const [formId, formData] of this.forms) {
            if (formData.isDirty) {
                await this.saveForm(formId, formData);
            }
        }
    }

    async saveForm(formId, formData) {
        try {
            const form = formData.form;
            const data = new FormData(form);
            data.append('autosave', '1');
            
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (response.ok) {
                formData.isDirty = false;
                formData.lastSaved = Date.now();
                
                // Show subtle save indicator
                this.showSaveIndicator(form);
            }
        } catch (error) {
            console.error('Auto-save failed:', error);
        }
    }

    showSaveIndicator(form) {
        const indicator = form.querySelector('.autosave-indicator') || this.createSaveIndicator(form);
        indicator.textContent = `Saved at ${new Date().toLocaleTimeString()}`;
        indicator.style.opacity = '1';
        
        setTimeout(() => {
            indicator.style.opacity = '0.5';
        }, 2000);
    }

    createSaveIndicator(form) {
        const indicator = document.createElement('div');
        indicator.className = 'autosave-indicator text-xs text-gray-500 mt-2';
        indicator.style.transition = 'opacity 0.3s';
        form.appendChild(indicator);
        return indicator;
    }
}

// Sidebar System
class Sidebar {
    constructor() {
        this.sidebar = document.querySelector('.sidebar');
        this.toggle = document.querySelector('[data-sidebar-toggle]');
        this.isOpen = window.innerWidth > 768;
        this.bindEvents();
    }

    bindEvents() {
        if (this.toggle) {
            this.toggle.addEventListener('click', () => this.toggle());
        }
        
        // Close on outside click on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && this.isOpen && 
                !this.sidebar.contains(e.target) && 
                !this.toggle.contains(e.target)) {
                this.close();
            }
        });
    }

    toggle() {
        this.isOpen ? this.close() : this.open();
    }

    open() {
        this.sidebar?.classList.add('open');
        this.isOpen = true;
    }

    close() {
        this.sidebar?.classList.remove('open');
        this.isOpen = false;
    }

    handleResize() {
        if (window.innerWidth > 768) {
            this.open();
        } else {
            this.close();
        }
    }
}

// Tooltip System
class TooltipSystem {
    constructor() {
        this.bindEvents();
    }

    bindEvents() {
        document.addEventListener('mouseenter', (e) => {
            if (e.target && e.target.closest) {
                const element = e.target.closest('[data-tooltip]');
                if (element) {
                    this.show(element);
                }
            }
        });
        
        document.addEventListener('mouseout', (e) => {
            if (e.target && e.target.closest) {
                const element = e.target.closest('[data-tooltip]');
                if (element) {
                    this.hide(element);
                }
            }
        });
    }

    show(element) {
        const text = element.getAttribute('data-tooltip');
        const tooltip = this.create(text);
        
        document.body.appendChild(tooltip);
        this.position(tooltip, element);
    }

    hide(element) {
        const tooltip = document.querySelector('.tooltip');
        if (tooltip) {
            tooltip.remove();
        }
    }

    create(text) {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip absolute bg-gray-900 text-white text-xs px-2 py-1 rounded z-50';
        tooltip.textContent = text;
        return tooltip;
    }

    position(tooltip, element) {
        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
    }
}

// Tab System
class TabSystem {
    constructor(container) {
        this.container = container;
        this.tabs = container.querySelectorAll('[data-tab]');
        this.panels = container.querySelectorAll('[data-tab-panel]');
        this.bindEvents();
        this.showTab(this.tabs[0]?.getAttribute('data-tab'));
    }

    bindEvents() {
        this.tabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                this.showTab(tab.getAttribute('data-tab'));
            });
        });
    }

    showTab(tabId) {
        // Hide all panels
        this.panels.forEach(panel => {
            panel.classList.add('hidden');
        });
        
        // Remove active class from all tabs
        this.tabs.forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show target panel
        const targetPanel = this.container.querySelector(`[data-tab-panel="${tabId}"]`);
        if (targetPanel) {
            targetPanel.classList.remove('hidden');
        }
        
        // Add active class to target tab
        const targetTab = this.container.querySelector(`[data-tab="${tabId}"]`);
        if (targetTab) {
            targetTab.classList.add('active');
        }
    }
}

// Dropdown System
class DropdownSystem {
    constructor(dropdown) {
        this.dropdown = dropdown;
        this.trigger = dropdown.querySelector('[data-dropdown-trigger]');
        this.menu = dropdown.querySelector('[data-dropdown-menu]');
        this.isOpen = false;
        this.bindEvents();
    }

    bindEvents() {
        this.trigger.addEventListener('click', (e) => {
            e.preventDefault();
            this.toggle();
        });
        
        document.addEventListener('click', (e) => {
            if (!this.dropdown.contains(e.target)) {
                this.close();
            }
        });
    }

    toggle() {
        this.isOpen ? this.close() : this.open();
    }

    open() {
        this.menu.classList.remove('hidden');
        this.isOpen = true;
    }

    close() {
        this.menu.classList.add('hidden');
        this.isOpen = false;
    }
}

// Initialize app when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.aurila = new AurilaApp();
    });
} else {
    window.aurila = new AurilaApp();
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    .notification-container {
        pointer-events: none;
    }
    
    .notification-container > * {
        pointer-events: auto;
    }
`;
document.head.appendChild(style);