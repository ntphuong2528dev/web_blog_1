<div class="sidebar">
    <div class="sidebar-logo">
        BlogAdmin
    </div>

    <div class="sidebar-menu">

        <a href="{{ url('/admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.posts.index') }}" class="{{ request()->is('admin/posts*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i>
            Posts
        </a>

        <a href="{{ route('admin.categories.index') }}" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
            <i class="bi bi-folder"></i>
            Categories
        </a>

        <a href="{{ route('admin.tags.index') }}" class="{{ request()->is('admin/tags*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            Tags
        </a>

        <a href="{{ route('admin.comments.index') }}" class="{{ request()->is('admin/comments*') ? 'active' : '' }}">
            <i class="bi bi-chat-dots"></i>
            Comments
        </a>

        <a href="{{ route('admin.users.index') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Users
        </a>

        <a href="{{ url('/') }}">
            <i class="bi bi-house"></i>
            View Website
        </a>

        <a href="{{ url('/logout') }}">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>
</div>