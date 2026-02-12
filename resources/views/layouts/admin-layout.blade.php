<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - Admin</title>
    <!-- CoreUI CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/coreui.min.css" rel="stylesheet" integrity="sha384-oMIIhJL1T5s+PxJr6+Qb0pO1IRFB6OGMM+J57UBT3UQKxSVsb++MkXpu9cLqaJxu" crossorigin="anonymous">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/icons@3.0.1/css/all.min.css">
    <style>
        /* Make wrapper responsive to sidebar */
        .wrapper {
            margin-left: 256px;
            transition: margin-left 0.15s;
        }

        /* When sidebar is narrow */
        .sidebar-narrow ~ .wrapper {
            margin-left: 64px;
        }

        /* Mobile responsiveness */
        @media (max-width: 991.98px) {
            .wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
        <div class="sidebar-header border-bottom">
            <div class="sidebar-brand">
                <div class="sidebar-brand-full fw-bold fs-5 text-white">ADMIN PANEL</div>
                <div class="sidebar-brand-narrow fw-bold text-white">AP</div>
            </div>
            <button class="btn-close d-lg-none" type="button" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
        </div>
                <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
            <!-- Dashboard Menu -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}" href="{{ route('admin-dashboard') }}">
                    <i class="nav-icon cil-speedometer"></i> Dashboard
                </a>
            </li>
            
            <!-- Users Menu -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="nav-icon cil-people"></i> Users
                </a>
            </li>
            
            <!-- Report Menu -->
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="nav-icon cil-chart-pie"></i> Report
                </a>
            </li>
        </ul>
        <div class="sidebar-footer border-top d-none d-md-flex">
            <button class="sidebar-toggler" type="button" id="sidebar-toggler"></button>
        </div>
    </div>

    <div class="wrapper d-flex flex-column min-vh-100">
        <header class="header header-sticky p-0 mb-4">
            <div class="container-fluid border-bottom px-4">
                <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
                    <i class="icon icon-lg cil-menu"></i>
                </button>
                <ul class="header-nav d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin-dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Settings</a></li>
                </ul>
                <ul class="header-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">
                        <i class="icon icon-lg cil-bell"></i>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="#">
                        <i class="icon icon-lg cil-envelope-open"></i>
                    </a></li>
                </ul>
                <ul class="header-nav">
                    <li class="nav-item py-1">
                        <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-md bg-primary text-white d-flex align-items-center justify-content-center">
                                <i class="icon icon-lg cil-user"></i>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pt-0">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Account</div>
                            <a class="dropdown-item" href="{{ route('admin.users.edit', auth()->id()) }}">
                                <i class="icon me-2 cil-pencil"></i> Edit Profile
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="icon me-2 cil-settings"></i> Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('admin.users.destroy', auth()->id()) }}" method="POST" class="d-inline" onsubmit="return confirm('Do you really want to delete your account?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="icon me-2 cil-trash"></i> Delete Account
                                </button>
                            </form>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="icon me-2 cil-account-logout"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="container-fluid px-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb my-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active"><span>Dashboard</span></li>
                    </ol>
                </nav>
            </div>
        </header>
        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                @yield('content')
            </div>
        </div>
        <footer class="footer px-4">
            <div><a href="#">{{ config('app.name') }}</a> © 2026</div>
            <div class="ms-auto">Powered by CoreUI</div>
        </footer>
    </div>

    <!-- CoreUI Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/js/coreui.bundle.min.js" integrity="sha384-SWhFOmxmv1pfTLKVBW7q8uossvuaWNeQFdmaWi6xdldiUjyqG9F6V2R2BOC8gkxx" crossorigin="anonymous"></script>
    <script>
        const header = document.querySelector('header.header');
        document.addEventListener('scroll', () => {
            if (header) {
                header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
            }
        });

        // Sidebar toggler functionality for narrow/wide mode
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggler = document.getElementById('sidebar-toggler');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggler && sidebar) {
                sidebarToggler.addEventListener('click', function() {
                    sidebar.classList.toggle('sidebar-narrow');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>