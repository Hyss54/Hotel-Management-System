<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ View::hasSection('title') ? 'Gold Plus Hotel - ' . View::yieldContent('title') : 'Gold Plus Hotel' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1d2e28;
            /* Dark Green */
            --secondary-color: #3b82f6;
            /* Blue 500 */
            --accent-color: #eab308;
            /* Yellow 500 - Gold */
            --bg-light: #f8fafc;
            --sidebar-width: 260px;
            --topbar-height: 64px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #1d2e28;
            color: #eab308;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        #sidebar .sidebar-header {
            padding: 16px 20px;
            background: rgba(0, 0, 0, 0.25);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: var(--topbar-height);
        }

        #sidebar ul.components {
            padding: 12px 0;
            margin-bottom: 0;
            flex-grow: 1;
        }

        #sidebar ul li a {
            padding: 11px 20px;
            font-size: 0.925rem;
            display: flex;
            align-items: center;
            color: #fbbf24;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        #sidebar ul li a i {
            width: 22px;
            margin-right: 12px;
            text-align: center;
            font-size: 1.05rem;
        }

        #sidebar ul li.active > a,
        #sidebar ul li a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
            border-left-color: var(--accent-color);
        }

        #sidebar ul.collapse a {
            padding-left: 48px;
            font-size: 0.875rem;
            color: #fde68a;
        }

        #sidebar ul.collapse a:hover,
        #sidebar ul.collapse a.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        /* Sidebar Backdrop on Mobile */
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(3px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        /* Main Content Layout */
        #content {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            position: relative;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            padding: 0 20px;
            height: var(--topbar-height);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .top-navbar .page-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .main-container {
            padding: 24px;
            flex-grow: 1;
        }

        /* Cards & Stat Components */
        .card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            background: #fff;
            transition: box-shadow 0.2s ease;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 14px 18px;
            font-weight: 600;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .stat-card .icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2.4rem;
            opacity: 0.22;
            pointer-events: none;
        }

        /* Tables & Responsive Design */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
            border-radius: 0 0 12px 12px;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 600;
            background: #f8fafc;
            padding: 12px 16px;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .table td {
            padding: 14px 16px;
            vertical-align: middle;
            color: #334155;
            font-size: 0.9rem;
        }

        .btn-toggle-sidebar {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-toggle-sidebar:hover,
        .btn-toggle-sidebar:focus {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* RESPONSIVE BREAKPOINTS (Mobile, Tablet, Desktop) */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
                width: 280px;
                max-width: 85vw;
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #content {
                width: 100% !important;
                margin-left: 0 !important;
            }

            .main-container {
                padding: 16px;
            }

            .top-navbar {
                padding: 0 14px;
            }

            .top-navbar .page-title {
                font-size: 1.05rem;
            }
        }

        @media (max-width: 575.98px) {
            .main-container {
                padding: 12px;
            }

            .card-header {
                padding: 12px 14px;
            }

            .stat-card .card-body {
                padding: 14px;
            }

            .stat-card h2 {
                font-size: 1.6rem;
            }

            .stat-card .icon {
                font-size: 2rem;
                right: 12px;
            }

            .table th, .table td {
                padding: 10px 12px;
            }
        }

        /* Print Styles */
        @media print {
            #sidebar,
            .sidebar-backdrop,
            .top-navbar,
            .btn,
            a.btn,
            .d-print-none {
                display: none !important;
            }

            #content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
                position: static !important;
            }

            .main-container {
                padding: 0 !important;
            }

            body {
                background-color: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin-bottom: 12px !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center">
                    <x-application-logo class="w-auto object-contain"
                        style="max-height: 42px; width: auto;" />
                </a>
                <button type="button" class="btn btn-sm btn-link text-warning p-0 d-lg-none fs-5" id="sidebarClose" aria-label="Close sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <ul class="list-unstyled components">
                @can('view-dashboard')
                    <li
                        class="{{ request()->routeIs('dashboard') || request()->routeIs('frontdesk.index') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="fas fa-desktop"></i>
                            @if(auth()->user()->hasRole('front_desk'))
                                Command Center
                            @else
                                Dashboard
                            @endif
                        </a>
                    </li>
                @endcan

                {{-- Remove the separate Front Desk Portal link if it's now the Dashboard --}}
                @if(!auth()->user()->hasRole('front_desk'))
                    @can('view-bookings')
                        <li class="{{ request()->routeIs('frontdesk.index') ? 'active' : '' }}">
                            <a href="{{ route('frontdesk.index') }}"><i class="fas fa-desktop"></i> Front Desk Portal</a>
                        </li>
                    @endcan
                @endif

                @can('view-bookings')
                    <li class="px-3 pt-3 pb-1 text-uppercase text-white opacity-75"
                        style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 700;">
                        Front Desk</li>
                    <li class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                        <a href="{{ route('bookings.index') }}"><i class="fas fa-calendar-check"></i> Bookings &
                            Check-ins</a>
                    </li>
                    <li class="{{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                        <a href="{{ route('incidents.index') }}"><i class="fas fa-exclamation-triangle"></i> Incident
                            Reports</a>
                    </li>
                @endcan

                @can('view-customers')
                    <li class="{{ request()->routeIs('customers.*', 'organizations.*') ? 'active' : '' }}">
                        <a href="{{ route('customers.index') }}"><i class="fas fa-users"></i> Guests / Customers</a>
                    </li>
                @endcan

                @can('view-rooms')
                    <li class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                        <a href="{{ route('rooms.index') }}"><i class="fas fa-bed"></i> Rooms</a>
                    </li>
                @endcan

                @if(auth()->user()->can('view-kitchen-orders') || auth()->user()->can('view-laundry-orders') || auth()->user()->can('view-bar-orders') || auth()->user()->can('update-room-status'))
                    <li class="px-3 pt-3 pb-1 text-uppercase text-white opacity-75"
                        style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 700;">
                        Services</li>
                @endif

                @can('view-kitchen-orders')
                    <li>
                        <a href="#kitchenSubmenu" data-bs-toggle="collapse"
                            class="dropdown-toggle {{ request()->is('kitchen*') || request()->is('food-menu*') ? '' : 'collapsed' }}">
                            <i class="fas fa-utensils"></i> Kitchen
                        </a>
                        <ul class="collapse list-unstyled {{ request()->is('kitchen*') || request()->is('food-menu*') ? 'show' : '' }}" id="kitchenSubmenu">
                            <li><a href="{{ route('kitchen.index') }}"
                                    class="{{ request()->routeIs('kitchen.index') ? 'active' : '' }}">Orders</a></li>
                            @can('view-food-menu')
                                <li><a href="{{ route('food-menu.index') }}"
                                        class="{{ request()->routeIs('food-menu.*') ? 'active' : '' }}">Food Menu</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('view-laundry-orders')
                    <li>
                        <a href="#laundrySubmenu" data-bs-toggle="collapse"
                            class="dropdown-toggle {{ request()->is('laundry*') ? '' : 'collapsed' }}">
                            <i class="fas fa-tshirt"></i> Laundry
                        </a>
                        <ul class="collapse list-unstyled {{ request()->is('laundry*') ? 'show' : '' }}" id="laundrySubmenu">
                            <li><a href="{{ route('laundry.index') }}"
                                    class="{{ request()->is('laundry') || request()->routeIs('laundry.index') ? 'active' : '' }}">Orders</a></li>
                            @can('view-laundry-items')
                                <li><a href="{{ route('laundry-items.index') }}"
                                        class="{{ request()->routeIs('laundry-items.*') ? 'active' : '' }}">Inventory</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('view-bar-orders')
                    <li>
                        <a href="#barSubmenu" data-bs-toggle="collapse"
                            class="dropdown-toggle {{ request()->is('bar*') ? '' : 'collapsed' }}">
                            <i class="fas fa-glass-martini-alt"></i> Bar
                        </a>
                        <ul class="collapse list-unstyled {{ request()->is('bar*') ? 'show' : '' }}" id="barSubmenu">
                            <li><a href="{{ route('bar.index') }}"
                                    class="{{ request()->routeIs('bar.index') ? 'active' : '' }}">Orders</a></li>
                            @can('view-bar-items')
                                <li><a href="{{ route('bar-items.index') }}"
                                        class="{{ request()->routeIs('bar-items.*') ? 'active' : '' }}">Inventory</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @if(auth()->user()->can('update-room-status') || auth()->user()->can('view-housekeeping-tasks'))
                    <li class="{{ request()->routeIs('housekeeping.*') ? 'active' : '' }}">
                        <a href="{{ route('housekeeping.index') }}"><i class="fas fa-broom"></i> Housekeeping</a>
                    </li>
                @endif

                @if(auth()->user()->can('view-bills') || auth()->user()->can('view-shifts') || auth()->user()->can('manage-shifts'))
                    <li class="px-3 pt-3 pb-1 text-uppercase text-white opacity-75"
                        style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 700;">
                        Finance</li>
                    @can('view-bills')
                        <li class="{{ request()->routeIs('bills.*') ? 'active' : '' }}">
                            <a href="{{ route('bills.index') }}"><i class="fas fa-file-invoice-dollar"></i> Bills & Payments</a>
                        </li>
                    @endcan
                    @if(auth()->user()->can('view-shifts') || auth()->user()->can('manage-shifts') || auth()->user()->can('view-bills'))
                        <li class="{{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                            <a href="{{ route('shifts.index') }}"><i class="fas fa-cash-register"></i> Shifts & Drawers</a>
                        </li>
                    @endif
                @endif

                @can('view-reports')
                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('management'))
                        <li>
                            <a href="#reportsSubmenu" data-bs-toggle="collapse"
                                class="dropdown-toggle {{ request()->is('reports*') ? '' : 'collapsed' }}">
                                <i class="fas fa-chart-bar"></i> Reports
                            </a>
                            <ul class="collapse list-unstyled {{ request()->is('reports*') ? 'show' : '' }}" id="reportsSubmenu">
                                <li><a href="{{ route('reports.daily-sales') }}"
                                        class="{{ request()->routeIs('reports.daily-sales') ? 'active' : '' }}">Daily Sales</a></li>
                                <li><a href="{{ route('reports.kitchen') }}"
                                        class="{{ request()->routeIs('reports.kitchen') ? 'active' : '' }}">Kitchen Orders</a></li>
                                <li><a href="{{ route('reports.bar') }}"
                                        class="{{ request()->routeIs('reports.bar') ? 'active' : '' }}">Bar Orders</a></li>
                                <li><a href="{{ route('reports.laundry') }}"
                                        class="{{ request()->routeIs('reports.laundry') ? 'active' : '' }}">Laundry Orders</a></li>
                                <li><a href="{{ route('reports.customers') }}"
                                        class="{{ request()->routeIs('reports.customers') ? 'active' : '' }}">Guest Reports</a></li>
                            </ul>
                        </li>
                    @endif
                @endcan

                @if(auth()->user()->can('manage-rooms') || auth()->user()->can('view-audit-logs') || auth()->user()->can('manage-users'))
                    <li class="px-3 pt-3 pb-1 text-uppercase text-white opacity-75"
                        style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 700;">
                        Admin</li>
                @endif

                @can('manage-rooms')
                    <li class="{{ request()->routeIs('room-types.*') ? 'active' : '' }}">
                        <a href="{{ route('room-types.index') }}"><i class="fas fa-layer-group"></i> Room Types</a>
                    </li>
                @endcan

                @can('view-audit-logs')
                    <li class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                        <a href="{{ route('audit-logs.index') }}"><i class="fas fa-history"></i> Audit Trail</a>
                    </li>
                @endcan

                @can('manage-users')
                    <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}"><i class="fas fa-user-shield"></i> Users & Staff</a>
                    </li>
                @endcan

                @can('approve-item-modifications')
                    @php
                        $pendingApprovalsCount = \App\Models\ItemModificationRequest::where('status', 'pending')->count()
                            + \App\Models\InventoryTransaction::where('transaction_type', 'restock')->where('status', 'pending')->count();
                    @endphp
                    <li class="{{ request()->routeIs('approvals.*') ? 'active' : '' }}">
                        <a href="{{ route('approvals.index') }}" class="d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-check-circle"></i> Item Approvals</span>
                            @if($pendingApprovalsCount > 0)
                                <span class="badge bg-warning text-dark rounded-pill me-2">{{ $pendingApprovalsCount }}</span>
                            @endif
                        </a>
                    </li>
                @endcan

                <li class="px-3 pt-3 pb-1 text-uppercase text-white opacity-75"
                    style="font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 700;">
                    Help</li>
                <li class="{{ request()->routeIs('user-guide.*') ? 'active' : '' }}">
                    <a href="{{ route('user-guide.index') }}"><i class="fas fa-book-open"></i> Easy User Guide</a>
                </li>
                <li>
                    <a href="{{ route('user-guide.pdf') }}"><i class="fas fa-file-pdf"></i> Download Guide (PDF)</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Topbar -->
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn-toggle-sidebar me-2 d-lg-none" id="sidebarToggle" aria-label="Toggle navigation">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="page-title">@yield('page_title', 'Dashboard')</h5>
                </div>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1d2e28&color=eab308&bold=true"
                            width="34" height="34" class="rounded-circle me-1 me-sm-2 border">
                        <span class="d-none d-sm-inline fw-semibold text-truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="dropdownUser">
                        <li class="px-3 py-2 border-bottom d-sm-none">
                            <div class="fw-bold">{{ auth()->user()->name }}</div>
                            <div class="small text-muted">{{ auth()->user()->email }}</div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fas fa-user-circle me-2 text-muted"></i> Profile</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('user-guide.index') }}"><i class="fas fa-book-open me-2 text-muted"></i> Easy User Guide</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('user-guide.pdf') }}"><i class="fas fa-file-pdf me-2 text-danger"></i> Download PDF Guide</a></li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Sign out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="main-container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarClose');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (!sidebar) return;
                sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (!sidebar) return;
                sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (sidebar.classList.contains('show')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    closeSidebar();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            // Close sidebar when clicking any navigation item on mobile
            if (sidebar) {
                const navLinks = sidebar.querySelectorAll('ul.components a:not([data-bs-toggle="collapse"])');
                navLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 992) {
                            closeSidebar();
                        }
                    });
                });
            }
        });
    </script>
    
    <!-- SweetAlert2 CDN for Modern Confirmation Modals -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Intercept form submissions requiring confirmation
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (form.dataset.confirmed === 'true') {
                    return true;
                }

                let confirmMsg = form.getAttribute('data-confirm');
                let onsubmitAttr = form.getAttribute('onsubmit');

                if (!confirmMsg && onsubmitAttr && onsubmitAttr.includes('confirm(')) {
                    const match = onsubmitAttr.match(/confirm\(['"](.+?)['"]\)/);
                    confirmMsg = match ? match[1] : 'Are you sure you want to proceed?';
                    form.removeAttribute('onsubmit'); // Remove native confirm
                }

                if (confirmMsg) {
                    e.preventDefault();
                    e.stopPropagation();
                    showCustomConfirmModal({
                        title: form.getAttribute('data-confirm-title'),
                        text: confirmMsg,
                        type: form.getAttribute('data-confirm-type'),
                        btnText: form.getAttribute('data-confirm-btn'),
                        onConfirm: function() {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }
                    });
                    return false;
                }
            }, true);

            // Intercept button/link clicks requiring confirmation
            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-confirm], [onclick*="confirm("]');
                if (!trigger) return;

                if (trigger.dataset.confirmed === 'true') {
                    return true;
                }

                let confirmMsg = trigger.getAttribute('data-confirm');
                let onclickAttr = trigger.getAttribute('onclick');

                if (!confirmMsg && onclickAttr && onclickAttr.includes('confirm(')) {
                    const match = onclickAttr.match(/confirm\(['"](.+?)['"]\)/);
                    confirmMsg = match ? match[1] : 'Are you sure you want to proceed?';
                    trigger.removeAttribute('onclick'); // Remove native confirm
                }

                if (confirmMsg) {
                    e.preventDefault();
                    e.stopPropagation();
                    showCustomConfirmModal({
                        title: trigger.getAttribute('data-confirm-title'),
                        text: confirmMsg,
                        type: trigger.getAttribute('data-confirm-type'),
                        btnText: trigger.getAttribute('data-confirm-btn'),
                        onConfirm: function() {
                            trigger.dataset.confirmed = 'true';
                            if (trigger.tagName === 'A') {
                                window.location.href = trigger.href;
                            } else if (trigger.form) {
                                trigger.form.dataset.confirmed = 'true';
                                trigger.form.submit();
                            } else {
                                trigger.click();
                            }
                        }
                    });
                    return false;
                }
            }, true);

            function showCustomConfirmModal(options) {
                const text = options.text || 'Are you sure you want to proceed?';
                const lower = text.toLowerCase();

                let isDelete = lower.includes('delete') || lower.includes('clear') || lower.includes('remove');
                let isApprove = lower.includes('approve');
                let isGenerate = lower.includes('generate') || lower.includes('create') || lower.includes('close') || lower.includes('checkout') || lower.includes('check out');

                let title = options.title || (isDelete ? 'Confirm Deletion' : (isApprove ? 'Confirm Approval' : (isGenerate ? 'Confirm Action' : 'Confirm Action')));
                let icon = isDelete ? 'warning' : (isApprove ? 'success' : 'question');
                let confirmClass = isDelete ? 'btn btn-danger btn-lg px-4 py-2 text-white fw-bold shadow-sm' : (isApprove ? 'btn btn-success btn-lg px-4 py-2 text-white fw-bold shadow-sm' : 'btn btn-primary btn-lg px-4 py-2 text-white fw-bold shadow-sm');
                let btnText = options.btnText || (isDelete ? 'Yes, Delete' : (isApprove ? 'Yes, Approve' : 'Yes, Proceed'));

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: icon,
                        showCancelButton: true,
                        confirmButtonText: btnText,
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0 p-3',
                            confirmButton: confirmClass + ' m-1',
                            cancelButton: 'btn btn-secondary btn-lg px-4 py-2 m-1'
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed && typeof options.onConfirm === 'function') {
                            options.onConfirm();
                        }
                    });
                }
            }

            window.showPendingOrdersWarning = function (pendingOrders, options) {
                if (!Array.isArray(pendingOrders) || pendingOrders.length === 0) {
                    if (options && typeof options.onConfirm === 'function') {
                        options.onConfirm();
                    }
                    return;
                }

                const opts = options || {};
                const title = opts.title || 'Pending Orders Alert';
                const intro = opts.intro || 'This guest still has uncompleted service orders:';
                const confirmText = opts.confirmText || 'Proceed Anyway';
                const cancelText = opts.cancelText || 'Go Back & Review';

                const escapeHtml = function (str) {
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                };

                const listItems = pendingOrders.map(function (order) {
                    const amount = Number(order.amount || 0).toFixed(2);
                    const unlinkBadge = order.linked_to_booking === false
                        ? ' <span class="badge bg-danger">Not linked to booking</span>'
                        : '';
                    return '<li class="mb-2 text-start">'
                        + '<strong>' + escapeHtml(order.type) + '</strong> '
                        + '<a href="' + escapeHtml(order.url) + '" target="_blank" class="fw-semibold text-decoration-underline">#' + escapeHtml(order.order_number) + '</a> '
                        + '<span class="badge bg-warning text-dark">' + escapeHtml(order.status_label) + '</span>'
                        + unlinkBadge
                        + ' — <strong>GH₵' + amount + '</strong>'
                        + '</li>';
                }).join('');

                const htmlBody = '<p class="mb-2">' + escapeHtml(intro) + '</p>'
                    + '<ul class="ps-3 mb-2">' + listItems + '</ul>'
                    + '<p class="small text-muted mb-0">Uncompleted or unlinked orders may not be included in the bill total.</p>';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: title,
                        html: htmlBody,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: confirmText,
                        cancelButtonText: cancelText,
                        reverseButtons: true,
                        focusCancel: true,
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0 p-3',
                            confirmButton: 'btn btn-warning text-dark fw-bold px-4 py-2 m-1',
                            cancelButton: 'btn btn-primary fw-bold px-4 py-2 m-1'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.isConfirmed && typeof opts.onConfirm === 'function') {
                            opts.onConfirm();
                        }
                    });
                } else {
                    const summary = pendingOrders.map(function (order) {
                        return '- ' + order.type + ' #' + order.order_number + ' (' + order.status_label + ', GH₵' + Number(order.amount || 0).toFixed(2) + ')';
                    }).join('\n');
                    if (window.confirm(title + '\n\n' + intro + '\n' + summary + '\n\n' + confirmText + '?')) {
                        if (typeof opts.onConfirm === 'function') {
                            opts.onConfirm();
                        }
                    }
                }
            };

            // Auto-link checked-in booking when selecting a guest on order creation forms
            document.querySelectorAll('select[data-sync-booking="true"]').forEach(function (customerSelect) {
                const bookingSelect = document.getElementById('booking_id');
                if (!bookingSelect) return;

                customerSelect.addEventListener('change', function () {
                    const selectedCustomerId = this.value;
                    if (!selectedCustomerId) {
                        bookingSelect.value = '';
                        return;
                    }
                    const matchingOption = Array.from(bookingSelect.options).find(function (opt) {
                        return opt.getAttribute('data-customer') === selectedCustomerId;
                    });
                    bookingSelect.value = matchingOption ? matchingOption.value : '';
                });
            });
        });
    </script>
    @stack('scripts')
</body>

</html>