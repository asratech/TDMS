<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRD/GA System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h5 class="text-white mb-0">
                            <i class="fas fa-car me-2"></i>
                            Test Drive
                        </h5>
                        <small class="text-white-50">{{ auth()->user()->branch->name ?? 'System' }}</small>
                    </div>
                    
                    <nav class="nav flex-column px-3">
                        @if(auth()->user()->hasMenuPermission('dashboard'))
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        @endif

                        @php
                            $hasMasterAccess = auth()->user()->hasMenuPermission('master_vehicles') ||
                                             auth()->user()->hasMenuPermission('master_branches') ||
                                             auth()->user()->hasMenuPermission('master_users') ||
                                             auth()->user()->hasMenuPermission('master_configurations') ||
                                             auth()->user()->hasMenuPermission('master_notification_templates') ||
                                             auth()->user()->hasMenuPermission('master_menu_permissions');
                        @endphp

                        @if($hasMasterAccess)
                        <div class="nav-item">
                            <a class="nav-link" data-bs-toggle="collapse" href="#masterMenu" role="button">
                                <i class="fas fa-database me-2"></i> Master Data
                                <i class="fas fa-chevron-down float-end mt-1"></i>
                            </a>
                            <div class="collapse" id="masterMenu">
                                @if(auth()->user()->hasMenuPermission('master_vehicles'))
                                <a class="nav-link ms-3" href="{{ route('master.vehicles.index') }}">
                                    <i class="fas fa-car me-2"></i> Kendaraan
                                </a>
                                @endif

                                @if(auth()->user()->hasMenuPermission('master_branches'))
                                <a class="nav-link ms-3" href="{{ route('master.branches.index') }}">
                                    <i class="fas fa-building me-2"></i> Cabang
                                </a>
                                @endif

                                @if(auth()->user()->hasMenuPermission('master_users'))
                                <a class="nav-link ms-3" href="{{ route('master.users.index') }}">
                                    <i class="fas fa-users me-2"></i> User
                                </a>
                                @endif

                                @if(auth()->user()->hasMenuPermission('master_configurations'))
                                <a class="nav-link ms-3" href="{{ route('master.configurations.index') }}">
                                    <i class="fas fa-cog me-2"></i> Konfigurasi
                                </a>
                                @endif

                                @if(auth()->user()->hasMenuPermission('master_notification_templates'))
                                <a class="nav-link ms-3" href="{{ route('master.notification-templates.index') }}">
                                    <i class="fas fa-envelope me-2"></i> Template Notifikasi
                                </a>
                                @endif

                                @if(auth()->user()->hasMenuPermission('master_menu_permissions'))
                                <a class="nav-link ms-3" href="{{ route('master.menu-permissions.index') }}">
                                    <i class="fas fa-key me-2"></i> Menu Permission
                                </a>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->hasMenuPermission('loans'))
                        <a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">
                            <i class="fas fa-file-alt me-2"></i> Peminjaman
                        </a>
                        @endif

                        @if(auth()->user()->hasMenuPermission('approvals'))
                        <a class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : '' }}" href="{{ route('approvals.index') }}">
                            <i class="fas fa-check-circle me-2"></i> Approval
                        </a>
                        @endif

                        @if(auth()->user()->hasMenuPermission('reports'))
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                            <i class="fas fa-chart-bar me-2"></i> Laporan
                        </a>
                        @endif
                    </nav>
                    
                    <div class="mt-auto p-3">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="{{ auth()->user()->avatar_url }}"
                                     alt="Avatar"
                                     class="rounded-circle me-2"
                                     width="32"
                                     height="32"
                                     style="object-fit: cover;">
                                <div>
                                    <div>{{ auth()->user()->name }}</div>
                                    <small class="text-white-50">{{ ucfirst(auth()->user()->role) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-edit me-2"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @stack('scripts')
</body>
</html>
