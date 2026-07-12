@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="/admin/"><i class='bx bx-home-alt'></i> Dashboard</a></li>
            <li><a href="/admin/users"><i class='bx bx-user'></i> Users</a></li>
            <li><a href="/admin/categories"><i class='bx bx-category'></i> Categories</a></li>
            <li><a href="/admin/products"><i class='bx bx-box'></i> Products</a></li>
            <li><a href="/admin/orders"><i class='bx bx-cart'></i> Orders</a></li>
            <li><a href="#" id="logoutBtn"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button id="sidebarToggle" class="btn btn-icon"><i class='bx bx-menu'></i></button>
                <h2 id="pageTitle">Dashboard</h2>
            </div>
            <div class="topbar-right">
                <div class="user-profile" id="userProfile">
                    <span>Admin</span>
                    <i class='bx bx-user-circle'></i>
                </div>
            </div>
        </header>

        <div class="admin-content" id="mainContent">
            <!-- Content will be injected here via JS for SPA feel, or loaded per page -->
            <div class="dashboard-stats flex justify-between" style="gap: 1rem; margin-top: 1rem;">
                <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 8px; flex: 1; box-shadow: var(--shadow-sm);">
                    <h3>Total Users</h3>
                    <p class="stat-value" id="statUsers">--</p>
                </div>
                <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 8px; flex: 1; box-shadow: var(--shadow-sm);">
                    <h3>Total Products</h3>
                    <p class="stat-value" id="statProducts">--</p>
                </div>
                <div class="stat-card" style="background: white; padding: 1.5rem; border-radius: 8px; flex: 1; box-shadow: var(--shadow-sm);">
                    <h3>Total Orders</h3>
                    <p class="stat-value" id="statOrders">--</p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@push('styles')
<style>
.admin-wrapper {
    display: flex;
    min-height: 100vh;
}
.admin-sidebar {
    width: 250px;
    background: #1e293b;
    color: white;
    transition: var(--transition);
}
.sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid #334155;
}
.sidebar-menu {
    list-style: none;
    padding: 1rem 0;
}
.sidebar-menu li a {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    color: #cbd5e1;
    gap: 0.75rem;
}
.sidebar-menu li.active a, .sidebar-menu li a:hover {
    background: #334155;
    color: white;
}
.admin-main {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.admin-topbar {
    background: white;
    padding: 1rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: var(--shadow-sm);
}
.topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.btn-icon {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--text-main);
}
.admin-content {
    padding: 1.5rem;
    flex: 1;
}
.stat-value {
    font-size: 2rem;
    font-weight: 700;
    margin-top: 0.5rem;
    color: var(--primary);
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('logoutBtn').addEventListener('click', async (e) => {
    e.preventDefault();
    try {
        UI.showLoader();
        await Api.post('/auth/logout');
        Api.clearToken();
        window.location.href = '/admin/login';
    } catch (error) {
        console.error('Logout error:', error);
        Api.clearToken(); // Clear token anyway if it fails
        window.location.href = '/admin/login';
    } finally {
        UI.hideLoader();
    }
});
</script>
@endpush
