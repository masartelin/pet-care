<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-paw"></i>
        </div>
        <div class="sidebar-brand-text mx-3">PetCare</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Manajemen</div>

    <li class="nav-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('services.index') }}">
            <i class="fas fa-fw fa-stethoscope"></i>
            <span>Layanan</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('pets.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('pets.index') }}">
            <i class="fas fa-fw fa-dog"></i>
            <span>Hewan Peliharaan</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('appointments.index') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Janji Temu</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
