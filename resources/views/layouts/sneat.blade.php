<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets/') }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Test Drive Management System')</title>

    <meta name="description" content="Test Drive Management System" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/favicon/favicon.ico" />

    <!-- Custom Notification Badge Styles -->
    <style>
        .notification-badge {
            position: absolute !important;
            top: -8px !important;
            right: -8px !important;
            min-width: 18px !important;
            height: 18px !important;
            font-size: 0.65rem !important;
            line-height: 18px !important;
            text-align: center !important;
            border-radius: 50% !important;
            z-index: 1000 !important;
            padding: 0 !important;
            border: 2px solid #fff !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3) !important;
            font-weight: bold !important;
        }

        .notification-badge:empty {
            display: none !important;
        }

        .nav-link.position-relative {
            position: relative !important;
            display: inline-block !important;
        }

        .dropdown-notifications .nav-link {
            padding: 0.5rem !important;
        }

        .notification-pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(220, 53, 69, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }

        /* Debug styles - remove after testing */
        #notificationBadge {
            background-color: #dc3545 !important;
            color: white !important;
        }
    </style>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Icon Styles -->
    <link rel="stylesheet" href="{{ asset('css/custom-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    @stack('styles')

    <!-- Custom CSS for our app -->
    <style>
        .app-brand-text {
            font-size: 1.25rem;
        }
        .menu-item.active > .menu-link {
            background-color: rgba(105, 108, 255, 0.16) !important;
            color: #696cff !important;
        }
        .menu-item.active > .menu-link .menu-icon {
            color: #696cff !important;
        }
    </style>

    <!-- Helpers -->
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/js/helpers.js"></script>
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/js/config.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('dashboard') }}" class="app-brand-link">
                        <span class="app-brand-logo demo">
                            <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path>
                                    <path d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z" id="path-3"></path>
                                    <path d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z" id="path-4"></path>
                                    <path d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z" id="path-5"></path>
                                </defs>
                                <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                                        <g id="Icon" transform="translate(27.000000, 15.000000)">
                                            <g id="Mask" transform="translate(0.000000, 8.000000)">
                                                <mask id="mask-2" fill="white">
                                                    <use xlink:href="#path-1"></use>
                                                </mask>
                                                <use fill="#696cff" xlink:href="#path-1"></use>
                                                <g id="Path-3" mask="url(#mask-2)">
                                                    <use fill="#696cff" xlink:href="#path-3"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                                                </g>
                                                <g id="Path-4" mask="url(#mask-2)">
                                                    <use fill="#696cff" xlink:href="#path-4"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                                                </g>
                                            </g>
                                            <g id="Triangle" transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                                <use fill="#696cff" xlink:href="#path-5"></use>
                                                <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </span>
                        <span class="app-brand-text demo menu-text fw-bolder ms-2">GAMAS</span>
                    </a>

                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    @if(auth()->user()->hasMenuPermission('dashboard'))
                    <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div data-i18n="Analytics">Dashboard</div>
                        </a>
                    </li>
                    @endif

                    @php
                        $hasTransactionAccess = auth()->user()->hasMenuPermission('loans') ||
                                                auth()->user()->hasMenuPermission('returns') ||
                                                auth()->user()->hasMenuPermission('maintenances');
                    @endphp

                    @if($hasTransactionAccess)
                     <li class="menu-header small text-uppercase">
                                <span class="menu-header-text">Peminjaman Kendaraan</span>
                            </li>
                    <li class="menu-item {{ (request()->routeIs('loans.*') || request()->routeIs('returns.*') || request()->routeIs('maintenances.*')) ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-transfer"></i>
                            <div data-i18n="Basic">Transaksi</div>
                        </a>
                        <ul class="menu-sub">
                           
                            @if(auth()->user()->hasMenuPermission('loans'))
                            <li class="menu-item {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                                <a href="{{ route('loans.index') }}" class="menu-link">
                                    <div data-i18n="Basic">Peminjaman</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('returns'))
                            <li class="menu-item {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                                <a href="{{ route('returns.index') }}" class="menu-link">
                                    <div data-i18n="Basic">Pengembalian</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('maintenances'))
                            <li class="menu-item {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
                                <a href="{{ route('maintenances.index') }}" class="menu-link">
                                    <div data-i18n="Basic">Maintenance Kendaraan</div>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    <!-- Approval -->
                    @if(auth()->user()->hasMenuPermission('approvals'))
                    <li class="menu-item {{ request()->routeIs('approvals.*') ? 'active' : '' }}">
                        <a href="{{ route('approvals.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-check-circle"></i>
                            <div data-i18n="Basic">Approval</div>
                        </a>
                    </li>
                    @endif

                    

                    <!-- Reports -->
                    @if(auth()->user()->hasMenuPermission('reports'))
                    <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <a href="{{ route('reports.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                            <div data-i18n="Basic">Laporan</div>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <a href="{{ route('notifications.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-bell"></i>
                            <div data-i18n="Analytics">Notifikasi</div>
                            @if(auth()->user()->unreadNotifications()->count() > 0)
                                <span class="badge badge-center bg-danger ms-2">{{ auth()->user()->unreadNotifications()->count() }}</span>
                            @endif
                        </a>
                    </li>

                    
                    @endif

                    <!-- Master Data -->
                    @php
                        $hasMasterAccess = auth()->user()->hasMenuPermission('master_vehicles') || 
                                         auth()->user()->hasMenuPermission('master_branches') || 
                                         auth()->user()->hasMenuPermission('master_users') || 
                                         auth()->user()->hasMenuPermission('master_configurations') || 
                                         auth()->user()->hasMenuPermission('master_notification_templates') || 
                                         auth()->user()->hasMenuPermission('master_menu_permissions');
                    @endphp

                    @if($hasMasterAccess)
                    <li class="menu-item {{ (
                        request()->routeIs('master.vehicles.*') ||
                        request()->routeIs('master.branches.*') ||
                        request()->routeIs('master.users.*') ||
                        request()->routeIs('master.menu-permissions.*') ||
                        request()->routeIs('master.configurations.*') ||
                        request()->routeIs('master.database-backup.*') ||
                        request()->routeIs('master.notification-templates.*')
                    ) ? 'active open' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons bx bx-collection"></i>
                            <div data-i18n="Basic">Master</div>
                        </a>
                        <ul class="menu-sub">
                            @if(auth()->user()->hasMenuPermission('master_vehicles'))
                            <li class="menu-item {{ request()->routeIs('master.vehicles.*') ? 'active' : '' }}">
                                <a href="{{ route('master.vehicles.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-car"></i>
                                    <div data-i18n="Basic">Kendaraan</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('master_branches'))
                            <li class="menu-item {{ request()->routeIs('master.branches.*') ? 'active' : '' }}">
                                <a href="{{ route('master.branches.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-buildings"></i>
                                    <div data-i18n="Basic">Cabang</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('master_users'))
                            <li class="menu-item {{ request()->routeIs('master.users.*') ? 'active' : '' }}">
                                <a href="{{ route('master.users.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons fas fa-users"></i>
                                    <div data-i18n="Basic">User</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('master_menu_permissions'))
                            <li class="menu-item {{ request()->routeIs('master.menu-permissions.*') ? 'active' : '' }}">
                                <a href="{{ route('master.menu-permissions.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-key"></i>
                                    <div data-i18n="Basic">Menu Permission</div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('master_configurations'))
                            <li class="menu-item {{ request()->routeIs('master.configurations.*') || request()->routeIs('master.database-backup.*') ? 'active open' : '' }}">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <i class="menu-icon tf-icons bx bx-cog"></i>
                                    <div data-i18n="Basic">Konfigurasi</div>
                                </a>
                                <ul class="menu-sub">
                                    <li class="menu-item {{ request()->routeIs('master.configurations.*') ? 'active' : '' }}">
                                        <a href="{{ route('master.configurations.index') }}" class="menu-link">
                                            <div data-i18n="Basic">Pengaturan Sistem</div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ request()->routeIs('master.database-backup.*') ? 'active' : '' }}">
                                        <a href="{{ route('master.database-backup.index') }}" class="menu-link">
                                            <div data-i18n="Basic">Backup Database</div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if(auth()->user()->hasMenuPermission('master_notification_templates'))
                            <li class="menu-item {{ request()->routeIs('master.notification-templates.*') ? 'active' : '' }}">
                                <a href="{{ route('master.notification-templates.index') }}" class="menu-link">
                                    <i class="menu-icon tf-icons bx bx-envelope"></i>
                                    <div data-i18n="Basic">Template Notifikasi</div>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    @if(auth()->user()->isAdmin())
                    <li class="menu-item {{ request()->routeIs('admin.user-approvals.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.user-approvals.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user-check"></i>
                            <div data-i18n="Basic">Persetujuan User</div>
                            @php
                                $pendingUsers = \App\Models\User::where('approval_status', 'pending')->count();
                            @endphp
                            @if($pendingUsers > 0)
                                <span class="badge bg-danger ms-2">{{ $pendingUsers }}</span>
                            @endif
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.loan-approvals.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.loan-approvals.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-check-circle"></i>
                            <div data-i18n="Basic">Persetujuan Peminjaman</div>
                            @php
                                $pendingLoans = \App\Models\LoanRequest::where('status', 'pending')->count();
                            @endphp
                            @if($pendingLoans > 0)
                                <span class="badge bg-warning ms-2">{{ $pendingLoans }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <i class="bx bx-search fs-4 lh-0"></i>
                                <input type="text" class="form-control border-0 shadow-none" placeholder="Search..." aria-label="Search..." />
                            </div>
                        </div>
                        <!-- /Search -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Notifications -->
                            <li class="nav-item navbar-dropdown dropdown-notifications dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" id="notificationDropdown">
                                    <i class="bx bx-bell bx-sm"></i>
                                    <span class="badge bg-danger notification-badge" id="notificationBadge" style="display: block;">
                                        {{ auth()->user()->unreadNotifications()->count() ?: '' }}
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="width: 380px;">
                                    <li class="dropdown-header d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Notifikasi</span>
                                        <a href="{{ route('notifications.index') }}" class="text-primary small">Lihat Semua</a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li>
                                        <div id="notificationList" class="notification-list" style="max-height: 300px; overflow-y: auto;">
                                            <div class="text-center py-3">
                                                <i class="bx bx-loader bx-spin"></i>
                                                <small class="text-muted d-block">Memuat notifikasi...</small>
                                            </div>
                                        </div>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li class="dropdown-footer text-center">
                                        <a href="{{ route('notifications.index') }}" class="btn btn-primary btn-sm w-100">
                                            <i class="bx bx-bell me-1"></i>
                                            Lihat Semua Notifikasi
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ Notifications -->

                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ auth()->user()->avatar_url }}" alt class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ auth()->user()->avatar_url }}" alt class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                                                    <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                PT. Buana Indomobil Trada, create by :
                                <a href="#" target="_blank" class="footer-link fw-bolder">Ahmad Sopian</a>
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/libs/popper/popper.js"></script>
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/js/bootstrap.js"></script>
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/vendor/js/menu.js"></script>

    <!-- Vendors JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Main JS -->
    <script src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/js/main.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Page-level scripts -->
    @stack('scripts')

    <!-- Notification JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Notification system initialized');

        // Load notifications on page load
        loadNotifications();

        // Refresh notifications every 30 seconds
        setInterval(loadNotifications, 30000);

        // Load notifications when dropdown is opened
        const notificationDropdown = document.getElementById('notificationDropdown');
        if (notificationDropdown) {
            notificationDropdown.addEventListener('click', function() {
                console.log('Notification dropdown clicked');
                loadNotifications();
            });
        } else {
            console.log('Notification dropdown not found');
        }
    });

    function loadNotifications() {
        fetch('/notifications/recent')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text();
            })
            .then(text => {
                try {
                    console.log('Raw response:', text);
                    const data = JSON.parse(text);
                    console.log('Parsed data:', data);
                    updateNotificationBadge(data.unread_count || 0);
                    updateNotificationList(data.notifications || []);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response text:', text);
                    // Set default values on parse error
                    updateNotificationBadge(0);
                    updateNotificationList([]);
                }
            })
            .catch(error => {
                console.error('Error loading notifications:', error);
                // Set default values on network error
                updateNotificationBadge(0);
                updateNotificationList([]);
            });
    }

    function updateNotificationBadge(count) {
        console.log('Updating notification badge with count:', count);
        const badge = document.getElementById('notificationBadge');
        if (badge) {
            console.log('Badge element found:', badge);
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.style.display = 'block';
                badge.style.visibility = 'visible';
                badge.style.opacity = '1';
                // Add pulse animation for new notifications
                badge.classList.add('notification-pulse');
                console.log('Badge shown with count:', badge.textContent, 'Display:', badge.style.display);
            } else {
                badge.textContent = '';
                badge.style.display = 'none';
                badge.style.visibility = 'hidden';
                badge.style.opacity = '0';
                badge.classList.remove('notification-pulse');
                console.log('Badge hidden');
            }
        } else {
            console.log('Badge element not found');
        }
    }

    // Force show badge for testing
    function forceShowBadge() {
        const badge = document.getElementById('notificationBadge');
        if (badge) {
            badge.textContent = '4';
            badge.style.display = 'block';
            badge.style.visibility = 'visible';
            badge.style.opacity = '1';
            badge.classList.add('notification-pulse');
            console.log('Badge force shown');
        }
    }

    function updateNotificationList(notifications) {
        const list = document.getElementById('notificationList');
        if (!list) return;

        if (!notifications || notifications.length === 0) {
            list.innerHTML = `
                <div class="text-center py-3">
                    <i class="bx bx-bell-off text-muted"></i>
                    <small class="text-muted d-block">Tidak ada notifikasi</small>
                </div>
            `;
            return;
        }

        let html = '';
        notifications.forEach(notification => {
            const isUnread = !notification.read_at;
            const iconClass = getNotificationIcon(notification.type);
            const timeAgo = formatTimeAgo(notification.created_at);

            // Safely get message and title
            const title = notification.title || 'Notifikasi';
            const message = notification.message || 'Tidak ada pesan';
            const truncatedMessage = message.length > 80 ? message.substring(0, 80) + '...' : message;

            html += `
                <div class="dropdown-item ${isUnread ? 'bg-light' : ''}" style="white-space: normal; padding: 12px 16px;">
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-2">
                            <i class="${iconClass} text-${getNotificationColor(notification.type)}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 ${isUnread ? 'fw-bold' : ''}" style="font-size: 0.875rem;">
                                ${title}
                            </h6>
                            <p class="mb-1 text-muted" style="font-size: 0.75rem;">
                                ${truncatedMessage}
                            </p>
                            <small class="text-muted">${timeAgo}</small>
                            ${isUnread ? '<span class="badge bg-primary ms-2" style="font-size: 0.6rem;">Baru</span>' : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        list.innerHTML = html;
    }

    function getNotificationIcon(type) {
        switch(type) {
            case 'overdue_reminder':
                return 'bx bx-error-circle';
            case 'return_reminder':
                return 'bx bx-time';
            default:
                return 'bx bx-bell';
        }
    }

    function getNotificationColor(type) {
        switch(type) {
            case 'overdue_reminder':
                return 'danger';
            case 'return_reminder':
                return 'warning';
            default:
                return 'primary';
        }
    }

    function formatTimeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);

        if (diffInSeconds < 60) {
            return 'Baru saja';
        } else if (diffInSeconds < 3600) {
            const minutes = Math.floor(diffInSeconds / 60);
            return `${minutes} menit yang lalu`;
        } else if (diffInSeconds < 86400) {
            const hours = Math.floor(diffInSeconds / 3600);
            return `${hours} jam yang lalu`;
        } else {
            const days = Math.floor(diffInSeconds / 86400);
            return `${days} hari yang lalu`;
        }
    }
    </script>

    @stack('scripts')

    <!-- Custom Pagination Styles -->
    <style>
        /* Custom Pagination Styling */
        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #696cff;
            border-color: #e7eaf3;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
        }

        .pagination .page-link:hover {
            color: #5f61e6;
            background-color: #f8f9fa;
            border-color: #e7eaf3;
        }

        .pagination .page-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(105, 108, 255, 0.25);
        }

        .pagination .page-item.active .page-link {
            background-color: #696cff;
            border-color: #696cff;
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #a7acb2;
            background-color: #fff;
            border-color: #e7eaf3;
            cursor: not-allowed;
        }

        .pagination .page-link i {
            font-size: 1rem;
        }

        /* Responsive pagination */
        @media (max-width: 576px) {
            .pagination .page-link {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
                min-width: 2rem;
                height: 2rem;
            }

            .pagination .page-link span {
                display: none !important;
            }

            .pagination .page-link i {
                font-size: 0.875rem;
            }
        }

        /* Pagination info styling */
        .pagination + .d-flex .text-muted {
            font-size: 0.8125rem;
        }

        /* Fix for SVG icons if any remain */
        .pagination svg {
            width: 1rem !important;
            height: 1rem !important;
            display: inline-block;
        }

        /* Remove Tailwind classes if they exist */
        .w-5, .h-5 {
            width: 1rem !important;
            height: 1rem !important;
        }
    </style>
</body>

</html>
