<div class="dashboard-sidebar">
    <div class="sidebar-header text-center py-4">
        <a href="{{ route('frontend.home') }}" class="d-inline-block">
            <img src="{{ asset('frontened/images/logo.png') }}" alt="Aduca" style="max-width: 150px;">
        </a>
    </div>
    
    <div class="sidebar-menu-wrap">
        @include('frontened.pages.users.sidebar-menu')
    </div>
</div>

<style>
.dashboard-sidebar {
    background: #fff;
    box-shadow: 0 0 40px rgba(82, 85, 90, 0.1);
    min-height: 100vh;
    position: sticky;
    top: 0;
}

.sidebar-header {
    border-bottom: 1px solid #e5e5e5;
}

.sidebar-menu-wrap {
    padding: 20px 0;
}

.sidebar-menu li {
    margin-bottom: 5px;
}

.sidebar-menu li a {
    padding: 12px 25px;
    color: #6c727c;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.sidebar-menu li a:hover {
    color: #1d3b53;
    background: #f7f8fa;
    text-decoration: none;
}

.sidebar-menu li.active a {
    color: #2d86eb;
    background: #f0f7ff;
    border-left-color: #2d86eb;
}

.sidebar-menu li a svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

.sidebar-menu .badge {
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 10px;
}
</style>
