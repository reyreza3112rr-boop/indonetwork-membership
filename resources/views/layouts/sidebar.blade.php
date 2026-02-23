<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <i class="fas fa-crown brand-image img-circle elevation-3"
           style="opacity: .8; margin-left:10px;"></i>
        <span class="brand-text font-weight-light">Membership App</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ Auth::user()->name }}
                </a>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- START PAGE --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- KHUSUS ADMIN --}}
                @role('admin')
                <li class="nav-item">
                    <a href="{{ url('perusahaan') }}" class="nav-link">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Perusahaan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('membership-type') }}" class="nav-link">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>Membership Type</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('member') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data Member</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('user') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>User</p>
                    </a>
                </li>
                @endrole

            </ul>
        </nav>

    </div>
</aside>