@php
    $sidebarVariant = request()->routeIs('admin.light') ? 'sb-sidenav-light' : 'sb-sidenav-dark';
@endphp
<nav class="sb-sidenav accordion {{ $sidebarVariant }}" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Core</div>

            {{-- Dashboard: dynamic active --}}
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>

            <div class="sb-sidenav-menu-heading">Management</div>

            {{-- User Management: dynamic active --}}
            <a class="nav-link {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}"
               href="{{ route('admin.accounts.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-users-cog"></i></div>
                User Management
            </a>

            {{-- Department Management: dynamic active --}}
            <a class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}"
               href="{{ route('admin.departments.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                Department Management
            </a>

            <div class="sb-sidenav-menu-heading">Settings</div>

            {{-- Profile: dynamic active --}}
            <a class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}"
               href="{{ route('profile') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-user-circle"></i></div>
                Profile
            </a>

            <div class="sb-sidenav-menu-heading">Interface</div>
            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts"
               aria-expanded="false" aria-controls="collapseLayouts">
                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                Layouts
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link" href="{{ route('admin.static') }}">Static Navigation</a>
                    <a class="nav-link" href="{{ route('admin.light') }}">Light Sidenav</a>
                </nav>
            </div>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages"
               aria-expanded="false" aria-controls="collapsePages">
                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                Pages
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth"
                       aria-expanded="false" aria-controls="pagesCollapseAuth">
                        Authentication
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                            <a class="nav-link" href="{{ route('forget') }}">Forgot Password</a>
                        </nav>
                    </div>
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError"
                       aria-expanded="false" aria-controls="pagesCollapseError">
                        Error
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('errors.401') }}">401 Page</a>
                            <a class="nav-link" href="{{ route('errors.404') }}">404 Page</a>
                            <a class="nav-link" href="{{ route('errors.500') }}">500 Page</a>
                        </nav>
                    </div>
                </nav>
            </div>

            <div class="sb-sidenav-menu-heading">Addons</div>

            {{-- Charts: dynamic active --}}
            <a class="nav-link {{ request()->routeIs('admin.charts') ? 'active' : '' }}"
               href="{{ route('admin.charts') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                Charts
            </a>

            <a class="nav-link" href="{{ route('admin.tables') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                Tables
            </a>
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        {{ auth()->check() ? auth()->user()->name : 'Start Bootstrap' }}
        @if(auth()->check())
            <span class="badge bg-secondary text-uppercase">{{ auth()->user()->role }}</span>
        @endif
    </div>
</nav>