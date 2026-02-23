<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | Indonetwork</title>

  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- NAVBAR -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">

      <!-- JAM -->
      <li class="nav-item">
        <a class="nav-link">
          <span class="badge badge-info" id="jam"></span>
        </a>
      </li>

      <!-- LONCENG -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> Data Member Update
          </a>
        </div>
      </li>

      <!-- LOGOUT -->
      <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
          @csrf
        </form>
      </li>

    </ul>
  </nav>

  <!-- SIDEBAR -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('dashboard') }}" class="brand-link">
      <i class="fas fa-crown brand-image img-circle elevation-3" style="opacity:.8;margin-left:10px;"></i>
      <span class="brand-text font-weight-light">Indonetwork</span>
    </a>

    <div class="sidebar">

      <!-- USER PANEL -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
               class="img-circle elevation-2">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
          <small class="text-muted">
            @role('admin') Admin @elserole('staff') Staff @endrole
          </small>
        </div>
      </div>

      <!-- MENU -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column"
            data-widget="treeview"
            role="menu"
            data-accordion="false">

          <!-- START PAGE -->
          <li class="nav-item has-treeview {{ request()->is('dashboard') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-rocket"></i>
              <p>
                Start Page
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- PERUSAHAAN -->
          <li class="nav-item">
            <a href="{{ url('perusahaan') }}"
               class="nav-link {{ request()->is('perusahaan*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-building"></i>
              <p>Perusahaan</p>
            </a>
          </li>

          <!-- MEMBERSHIP TYPE -->
          <li class="nav-item">
            <a href="{{ url('membership-type') }}"
               class="nav-link {{ request()->is('membership-type*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-id-card"></i>
              <p>Membership Type</p>
            </a>
          </li>

          <!-- MEMBER -->
          <li class="nav-item">
            <a href="{{ url('member') }}"
               class="nav-link {{ request()->is('member*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-users"></i>
              <p>Data Member</p>
            </a>
          </li>

          <!-- USER -->
          @role('admin')
          <li class="nav-item">
            <a href="{{ url('user') }}"
               class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-cog"></i>
              <p>User</p>
            </a>
          </li>
          @endrole

        </ul>
      </nav>

    </div>
  </aside>

  <!-- CONTENT -->
  <div class="content-wrapper">

    <section class="content-header">
      <div class="container-fluid">
        <h1>@yield('page')</h1>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </section>

  </div>

  <footer class="main-footer text-center">
    <strong>Copyright &copy; 2026 Indonetwork</strong>
  </footer>

</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script>
function updateJam(){
  const now = new Date();
  const jam = now.toLocaleTimeString('id-ID');
  document.getElementById('jam').innerHTML = jam + " WIB";
}
setInterval(updateJam,1000);
updateJam();
</script>

</body>
</html>