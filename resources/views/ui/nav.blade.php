<nav class="navbar navbar-expand bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/users">MyBlog</a>
        <div class="navbar-nav ms-auto gap-2">
            <a class="nav-link {{ request()->is('users') ? 'active fw-semibold text-primary' : '' }}" href="/users">Users</a>
            <a class="nav-link {{ request()->is('blogs') ? 'active fw-semibold text-primary' : '' }}" href="/blogs">Blogs</a>
            <a class="nav-link {{ request()->is('blogs/create') ? 'active fw-semibold text-primary' : '' }}" href="/blogs/create">New blog</a>
            <a class="nav-link {{ request()->is('trash') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('trash.index') }}">Trash</a>
        </div>
    </div>
</nav>