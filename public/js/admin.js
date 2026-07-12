/**
 * Admin Panel UI Utilities
 */

const UI = {
    // Show a toast notification
    toast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        let iconClass = 'bx-check-circle';
        if (type === 'error') iconClass = 'bx-x-circle';
        if (type === 'warning') iconClass = 'bx-error';

        toast.innerHTML = `
            <i class='bx ${iconClass}'></i>
            <span>${message}</span>
        `;

        container.appendChild(toast);

        // Trigger animation
        setTimeout(() => toast.classList.add('show'), 10);

        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    success(message) { this.toast(message, 'success'); },
    error(message) { this.toast(message, 'error'); },
    warning(message) { this.toast(message, 'warning'); },

    // Show/hide loading overlay
    showLoader() {
        let loader = document.getElementById('globalLoader');
        if (!loader) {
            loader = document.createElement('div');
            loader.id = 'globalLoader';
            loader.className = 'loader-overlay';
            loader.innerHTML = '<div class="spinner"></div>';
            document.body.appendChild(loader);
        }
        setTimeout(() => loader.classList.add('active'), 10);
    },

    hideLoader() {
        const loader = document.getElementById('globalLoader');
        if (loader) {
            loader.classList.remove('active');
        }
    },

    // Check auth on non-login pages
    checkAuth() {
        const isLoginPage = window.location.pathname.includes('/login');
        const token = Api.getToken();
        
        if (!token && !isLoginPage) {
            window.location.href = '/admin/login';
        } else if (token && isLoginPage) {
            window.location.href = '/admin/';
        }
    }
};

// Auto check auth on load
document.addEventListener('DOMContentLoaded', () => {
    UI.checkAuth();
});
