<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/student') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <span class="brand-icon">✦</span>
        </div>
        <div class="sidebar-brand-text mx-3">SB Admin 2</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->is('student') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/student') }}">
            <span class="nav-icon">▣</span>
            <span>Data Siswa</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('student/add') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/student/add') }}">
            <span class="nav-icon">＋</span>
            <span>Tambah Siswa</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Praktikum
    </div>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <span class="nav-icon">⌁</span>
            <span>View Laravel</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" type="button"></button>
    </div>

</ul>
