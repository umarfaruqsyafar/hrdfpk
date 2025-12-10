<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img">
                <img src="{{ asset('assets/images/logos/dark-logo.svg') }}" width="180" alt="" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item {{ Route::is('dashboard') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('dashboard') ? 'text-white' : '' }}"
                        href="{{ route('dashboard') }}">
                        <span>
                            <i class="ti ti-layout-dashboard"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                @hasanyrole('admin|admin-hrd|hrd|fpk')
                <li class="sidebar-item {{ Route::is('app.project*') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('app.project*') ? 'text-white' : '' }}"
                        href="{{ route('app.project') }}" wire:navigate>
                        <span>
                            <i class="ti ti-building-community"></i>
                        </span>
                        <span class="hide-menu">Daftar Proyek</span>
                    </a>
                </li>
                @endhasanyrole

                @hasanyrole('admin|admin-hrd')
                <!-- Setting -->
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">SETTING</span>
                </li>
                <li class="sidebar-item {{ Route::is('users') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('users') ? 'text-white' : '' }}"
                        href="{{ route('users') }}">
                        <span>
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="hide-menu">Users</span>
                    </a>
                </li>
                @hasanyrole('admin')
                <li class="sidebar-item {{ Route::is('permissions') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('permissions') ? 'text-white' : '' }}"
                        href="{{ route('permissions') }}">
                        <span>
                            <i class="ti ti-license"></i>
                        </span>
                        <span class="hide-menu">permissions</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Route::is('roles') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('roles') ? 'text-white' : '' }}"
                        href="{{ route('roles') }}">
                        <span>
                            <i class="ti ti-address-book"></i>
                        </span>
                        <span class="hide-menu">roles</span>
                    </a>
                </li>
                @endhasanyrole
                @endhasanyrole

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">PROFILE</span>
                </li>
                <li class="sidebar-item {{ Route::is('my-account') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('my-account') ? 'text-white' : '' }}" href="{{ route('my-account') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-user"></i>
                        </span>
                        <span class="hide-menu">My Profile</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Route::is('change-password') ? 'bg-primary rounded' : '' }}">
                    <a class="sidebar-link {{ Route::is('change-password') ? 'text-white' : '' }}" href="{{ route('change-password') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-lock-open"></i>
                        </span>
                        <span class="hide-menu">Change Password</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                        @csrf
                        <button class="sidebar-link btn w-100" aria-expanded="false">
                            <span>
                                <i class="ti ti-logout"></i>
                            </span>
                            <span class="hide-menu">Logout</span>
                        </button>
                    </form>
                </li>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>