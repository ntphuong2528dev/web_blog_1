<div class="topbar">
    <div>
        <i class="bi bi-list fs-4"></i>
        <a href="{{ url('/') }}" class="ms-4 text-dark text-decoration-none">Home</a>
        <a href="#" class="ms-4 text-dark text-decoration-none">Contact</a>
    </div>

    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-bell"></i>
        <i class="bi bi-fullscreen"></i>

        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
            {{ strtoupper(substr(Auth::user()->userName ?? 'A', 0, 1)) }}
        </div>

        <span>{{ Auth::user()->userName ?? 'admin' }}</span>
    </div>
</div>