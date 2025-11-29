<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('dashboard.index') }}">
            <span class="align-middle">Admin ges</span>
        </a>

        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Pages
            </li>

            @auth
                <li class="sidebar-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('dashboard.index') }}">
                        <i class="align-middle" data-feather="sliders"></i>
                        <span class="align-middle">Dashboard</span>
                    </a>
                </li>
            @endauth

            {{-- <li class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('profile.index') }}">
                    <i class="align-middle" data-feather="user"></i>
                    <span class="align-middle">Profile</span>
                </a>
            </li> --}}

            <li class="sidebar-header">
                Master
            </li>

            <li class="sidebar-item {{ request()->routeIs('master.instruktur.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('master.instruktur.index') }}">
                    <i class="align-middle" data-feather="check-square"></i>
                    <span class="align-middle">Instruktur</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('master.kursus.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('master.kursus.index') }}">
                    <i class="align-middle" data-feather="check-square"></i>
                    <span class="align-middle">Kursus</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('master.peserta.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('master.peserta.index') }}">
                    <i class="align-middle" data-feather="check-square"></i>
                    <span class="align-middle">Peserta</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('master.peserta-kursus.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('master.peserta-kursus.index') }}">
                    <i class="align-middle" data-feather="check-square"></i>
                    <span class="align-middle">Peserta Kursus</span>
                </a>
            </li>

            <li class="sidebar-header">
                Sistem
            </li>

            <li class="sidebar-item {{ request()->routeIs('kursus.view') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('kursus.view') }}">
                    <i class="align-middle" data-feather="bar-chart-2"></i>
                    <span class="align-middle">Card</span>
                </a>
            </li>

        </ul>
    </div>
</nav>
