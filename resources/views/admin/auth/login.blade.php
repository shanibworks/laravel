@extends('admin.layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Admin Panel</h1>
            <p>Sign in to your account</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" class="form-control" required placeholder="admin@example.com">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const submitBtn = e.target.querySelector('button[type="submit"]');

    try {
        UI.showLoader();
        submitBtn.disabled = true;
        
        const response = await Api.post('/auth/login', { email, password });
        
        if (response.success && response.data.token) {
            // Check if user is an admin
            if (response.data.user.role === 'admin') {
                Api.setToken(response.data.token);
                UI.success('Logged in successfully!');
                setTimeout(() => {
                    window.location.href = '/admin/';
                }, 1000);
            } else {
                UI.error('Access denied. Admin role required.');
            }
        }
    } catch (error) {
        if (error.data && error.data.message) {
            UI.error(error.data.message);
        } else {
            UI.error('An error occurred during login.');
        }
    } finally {
        UI.hideLoader();
        submitBtn.disabled = false;
    }
});
</script>
@endpush
