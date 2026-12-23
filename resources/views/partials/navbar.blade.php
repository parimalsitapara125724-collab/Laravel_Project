<header class="topbar d-flex align-items-center gap-3 px-3 px-md-4">
    <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Open menu">
        <i class="bi bi-list fs-4"></i>
    </button>

    <div class="d-none d-md-block text-muted small">
        <i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, d F Y') }}
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">
    @include('partials.theme-toggle')
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle me-1"></i>
            <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}<br>
                <span class="badge text-bg-{{ auth()->user()->role === 'admin' ? 'danger' : 'primary' }}">{{ auth()->user()->role_label }}</span></span></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                {{-- Logout is a POST form (protected by CSRF) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
    </div>
</header>
