<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        <i class="fas fa-envelope-open-text brand-image img-circle elevation-3" style="opacity: .8"></i>
        <span class="brand-text font-weight-bold">Aplikasi Surat</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Info (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom border-secondary">
            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Pengguna' }}</a>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat text-sm" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-header text-uppercase text-secondary">Menu Utama</li>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Admin -->
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Data Admin</p>
                    </a>
                </li>

                <!-- Surat Section -->
                <li class="nav-header text-uppercase text-secondary mt-3">Manajemen Surat</li>

                <li class="nav-item">
                    <a href="{{ route('surat-keluars.index') }}" class="nav-link {{ request()->routeIs('surat-keluars.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-paper-plane"></i>
                        <p>Surat masuk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('surats.index') }}" class="nav-link {{ request()->routeIs('surats.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>Surat keluar</p>
                    </a>
                </li>


                <!-- Logout -->
                <li class="nav-header text-uppercase text-secondary mt-3">Lainnya</li>
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link text-danger"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Keluar</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>

            </ul>
        </nav>
    </div>
</aside>
