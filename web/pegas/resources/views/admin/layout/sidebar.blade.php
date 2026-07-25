<ul class="navbar-nav bg-primary-custom sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-fire"></i>
        </div>
        <div class="sidebar-brand-text mx-2">PeGas Admin</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Data Master</div>

    <li class="nav-item {{ request()->is('admin/data-user*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.data-user') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Data User</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/data-penjualan-user*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.data-penjualan-user.index') }}">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>Data Penjualan User</span>
        </a>
    </li>
    
    <li class="nav-item {{ request()->is('admin/hasil-prediksi*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.hasil-prediksi') }}">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Hasil Prediksi User</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Management Konten</div>

    <li class="nav-item {{ request()->is('admin/management-bantuan*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.management-bantuan.index') }}">
            <i class="fas fa-fw fa-headset"></i>
            <span>Bantuan</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/management-artikel*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.management-artikel.index') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Berita</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/management-faq*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.management-faq.index') }}">
            <i class="fas fa-fw fa-question-circle"></i>
            <span>FAQ</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ url('/') }}">
            <i class="fas fa-fw fa-arrow-left"></i>
            <span>Landing Page</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>