<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Start Bootstrap</a>

    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
            <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>

    <!-- Navbar-->
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                @if(auth()->check() && auth()->user()->profile_picture_url)
                    <img src="{{ auth()->user()->profile_picture_url }}"
                         alt="{{ auth()->user()->name }}"
                         class="rounded-circle me-1"
                         style="width: 28px; height: 28px; object-fit: cover;">
                @else
                    <i class="fas fa-user fa-fw"></i>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                @if(auth()->check())
                    <li><h6 class="dropdown-header">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</h6></li>
                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
                    @if(auth()->user()->isAdmin())
                        <li><a class="dropdown-item" href="{{ route('admin.accounts.index') }}"><i class="fas fa-users-cog me-2"></i>User Management</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.departments.index') }}"><i class="fas fa-building me-2"></i>Department Management</a></li>
                    @endif
                    <li><hr class="dropdown-divider" /></li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>