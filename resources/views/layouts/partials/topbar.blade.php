<header class="topbar">
    {{-- KIRI: TOGGLE + TITLE --}}
    <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggle" class="topbar-icon-btn d-lg-none">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h6 class="topbar-title">@yield('title', 'Dashboard')</h6>
            <div class="small text-muted d-none d-sm-block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </div>

    {{-- KANAN: ACTIONS --}}
    <div class="d-flex align-items-center gap-2">
        {{-- DARK MODE TOGGLE --}}
        <button id="darkModeToggle" class="topbar-icon-btn" title="Toggle Dark Mode">
            <i class="bi bi-moon-stars"></i>
        </button>

        {{-- NOTIFICATION --}}
        <a href="#" class="topbar-icon-btn position-relative" title="Notifikasi">
            <i class="bi bi-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: .6rem;">
                0
            </span>
        </a>

        {{-- USER DROPDOWN --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-light d-flex align-items-center gap-2 dropdown-toggle px-2"
                    data-bs-toggle="dropdown">
                <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=3b82f6&color=fff' }}"
                     class="rounded-circle" width="28" height="28" alt="">
                <span class="d-none d-sm-inline fw-medium small">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <h6 class="dropdown-header">
                        {{ auth()->user()->name }}
                        <div class="small text-muted fw-normal">{{ auth()->user()->email }}</div>
                    </h6>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>