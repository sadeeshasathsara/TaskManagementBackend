<!DOCTYPE html>
@php
    $functionmenu = trim(request()->path(), '/');
    $segments = explode('/', $functionmenu);
    $functionmenu2 = last($segments);
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ServicePro'))</title>

    <!-- Favicon -->
     <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

   

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Bootstrap 4.6 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- jQuery & Bootstrap JS & Feather Icons -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    <!-- Restore sidebar state before first paint (no flash) -->
    <script>
        try { if (localStorage.getItem('sp.sidebar') === 'collapsed') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}
        window.spToggleSidebar = function () {
            var c = document.documentElement.classList.toggle('sidebar-collapsed');
            try { localStorage.setItem('sp.sidebar', c ? 'collapsed' : 'expanded'); } catch (e) {}
            return c;
        };
    </script>

    <!-- Scripts / Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f2f6fc !important;
            color: #333;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ══ TOP NAVBAR ══ */
        .topnavbarcolor {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;
            background-color: var(--primary) !important;
        }

       
        .nowrap {
            white-space: nowrap;
            overflow-x: auto;
            flex-wrap: nowrap !important;
            border-bottom: 1px solid #e2e8f0;
            padding-left: 5px;
            padding-right: 5px;
            margin-bottom: 15px;
        }

        .navbtncolor {
            background-color: transparent !important;
            color: #64748b !important;
            border: none !important;
            border-bottom: 3px solid transparent !important;
            border-radius: 0 !important;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 8px 16px;
            margin-right: 8px;
            margin-bottom: -1px;
            cursor: pointer !important;
            transition: all 0.2s ease-in-out;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            box-shadow: none !important;
            outline: none !important;
        }

        .navbtncolor:hover {
            color: var(--primary) !important;
            border-bottom: 3px solid rgba(26, 198, 217, 0.5) !important;
            background-color: rgba(26, 198, 217, 0.05) !important;
            cursor: pointer !important;
        }

        .navbtncolor.active,
        .navbtncolor.navbtnactive,
        .navbtncolor:active,
        .navbtncolor.focus {
            color: var(--primary) !important;
            border-bottom: 3px solid var(--primary) !important;
            font-weight: 700 !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        .navbtncolor .caret {
            margin-left: 5px;
        }

        .topnav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: white !important;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .brand-icon-circle {
            background-color: #ffffff;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .brand-icon-circle i {
            color: var(--primary);
            font-size: 16px;
        }

        .btn-toggle-sidebar {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.85);
            font-size: 18px;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            margin-left: 10px;
        }

        .btn-toggle-sidebar:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        /* Search Bar */
        .nav-search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            margin-left: 15px;
        }

        .nav-search-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.75);
            font-size: 13px;
            pointer-events: none;
        }

        .nav-search-input {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            padding: 7px 16px 7px 36px;
            min-width: 260px;
            height: 36px;
            outline: none;
            transition: all 0.2s;
        }

        .nav-search-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .nav-search-input:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
        }

        /* Nav Right Items */
        .nav-right-items {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .nav-btn-icon {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.85);
            font-size: 16px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .nav-btn-icon:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .user-avatar-btn {
            width: 38px;
            height: 38px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .user-avatar-btn:hover {
            border-color: #ffffff;
        }

        .user-profile-menu {
            position: absolute;
            right: 0;
            top: 50px;
            width: 230px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: none;
            overflow: hidden;
            z-index: 1050;
        }

        .user-menu-header {
            padding: 16px;
            background: #f8fafc;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        /* ══ SIDEBAR: icon + label, grouped, collapsible to an icon rail ══ */
        :root { --sidebar-w: 240px; }
        html.sidebar-collapsed { --sidebar-w: 78px; }

        .sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            height: calc(100vh - 60px);
            width: var(--sidebar-w);
            background: var(--surface);
            padding: 16px 14px 20px;
            z-index: 99;
            transition: width .25s ease, left .25s ease;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.06);
            border-right: 1px solid var(--border-color);
            overflow-x: hidden;
            overflow-y: auto;
        }
        .sidebar .nav-section { margin: 0 0 6px; }
        .sidebar .nav-list { margin: 0; padding: 0; list-style: none; }
        .sidebar li { position: relative; margin: 6px 0; list-style: none; }

        .sidebar .nav-heading {
            margin: 14px 0 4px;
            padding: 0 12px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap;
        }
        .sidebar .nav-section:first-child .nav-heading { margin-top: 6px; }

        .sidebar li a {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 46px;
            width: 100%;
            padding: 10px 16px 10px 13px;
            border-left: 3px solid transparent;
            border-radius: 10px;
            text-decoration: none;
            color: var(--neutral);
            transition: background .2s, color .2s;
        }
        .sidebar li a i {
            flex: 0 0 22px;
            width: 22px;
            text-align: center;
            font-size: 17px;
            color: var(--muted);
            transition: color .2s;
        }
        .sidebar .nav-label {
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar li a:hover { background: var(--neutral-bg); color: var(--text); }
        .sidebar li a:hover i { color: var(--text); }
        /* active: pale teal tint, dark teal text, 3px teal left edge */
        .sidebar li.active a {
            background: var(--primary-tint);
            color: var(--primary-deep);
            font-weight: 600;
            border-left-color: var(--primary-dark);
        }
        .sidebar li.active a i { color: var(--primary-deep); }
        .sidebar li a:focus-visible { outline: 2px solid var(--primary-deep); outline-offset: 2px; }
        .btn-toggle-sidebar:focus-visible { outline: 3px solid var(--hero-btn-bg); outline-offset: 1px; background: rgba(255, 255, 255, 0.15); }

        /* Collapsed icon rail (desktop): the label becomes a hover/focus tooltip */
        @media (min-width: 769px) {
            html.sidebar-collapsed .sidebar { overflow: visible; padding: 8px 14px 16px; }
            html.sidebar-collapsed .sidebar .nav-heading {
                height: 1px; margin: 10px 8px; padding: 0; overflow: hidden;
                font-size: 0; background: var(--border-color);
            }
            html.sidebar-collapsed .sidebar .nav-section:first-child .nav-heading { display: none; }
            html.sidebar-collapsed .sidebar li a { justify-content: center; padding: 0; border-left: 0; }
            html.sidebar-collapsed .sidebar li.active a { box-shadow: inset 3px 0 0 var(--primary-dark); }
            html.sidebar-collapsed .sidebar .nav-label {
                position: absolute;
                top: 50%;
                left: calc(100% + 14px);
                transform: translateY(-50%);
                z-index: 999;
                padding: 6px 12px;
                border-radius: 6px;
                background: var(--ink);
                color: var(--on-hero);
                font-size: 13px;
                font-weight: 600;
                opacity: 0;
                pointer-events: none;
                overflow: visible;
                transition: opacity .2s;
            }
            html.sidebar-collapsed .sidebar li:hover .nav-label,
            html.sidebar-collapsed .sidebar li:focus-within .nav-label { opacity: 1; }
        }

        .sidebar-backdrop { display: none; }

        /* ══ HOME / CONTENT SECTION ══ */
        .home-section {
            position: relative;
            background: var(--light);
            min-height: calc(100vh - 60px);
            margin-top: 60px;
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            transition: margin-left .25s ease, width .25s ease;
            padding: 15px;
        }

        @media (max-width: 768px) {
            .sidebar { left: -260px; width: 240px; box-shadow: none; }
            html.sidebar-collapsed .sidebar { width: 240px; }
            .sidebar.mobile-open { left: 0; box-shadow: 0 0 30px rgba(0, 0, 0, .25); }
            .sidebar-backdrop.show { display: block; position: fixed; inset: 60px 0 0 0; background: rgba(15, 17, 23, .35); z-index: 98; }
            .home-section { margin-left: 0; width: 100%; }
            .nav-search-wrapper { display: none; }
        }
    </style>

    @yield('style')
</head>

<body class="nav-fixed" x-data="{ mobileSidebarOpen: false, userMenuOpen: false }">
    <div id="app">
        <!-- ══ TOP NAVBAR ══ -->
        <nav class="topnav navbar navbar-expand shadow navbar-light topnavbarcolor" id="sidenavAccordion">
            <div class="d-flex align-items-center" style="display: flex; align-items: center;">
                <a class="navbar-brand font-weight-bold d-flex align-items-center" href="{{ route('dashboard') }}">
                    <div class="brand-icon-circle">
                        <i class="fas fa-satellite"></i>
                    </div>
                    <span>ServicePro</span>
                </a>

                <button class="btn-toggle-sidebar" id="sidebarToggle" @click="window.innerWidth <= 768 ? mobileSidebarOpen = !mobileSidebarOpen : spToggleSidebar()" type="button" title="Toggle Sidebar" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>

                {{-- Search Bar --}}
                <div class="nav-search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="search" class="nav-search-input" placeholder="Search..." aria-label="Search">
                </div>
            </div>

            <!-- Right Profile & Notifications -->
            <div class="nav-right-items">
                <!-- Notifications Bell -->
                <button class="nav-btn-icon" title="Notifications" type="button">
                    <i class="fas fa-bell"></i>
                    <span style="position: absolute; top: 8px; right: 8px; width: 8px; height: 8px; background: #fff; border-radius: 50%;"></span>
                </button>

                <!-- User Dropdown -->
                <div style="position: relative;">
                    <div class="user-avatar-btn" @click="userMenuOpen = !userMenuOpen">
                        <div style="font-weight: 700; color: var(--primary); font-size: 14px;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                        </div>
                    </div>

                    <!-- Dropdown Content -->
                    <div x-show="userMenuOpen" 
                         @click.away="userMenuOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="user-profile-menu"
                         style="display: none;">
                        <div class="user-menu-header">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; margin: 0 auto 8px;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                            </div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 14px;">{{ auth()->user()->name ?? 'User' }}</div>
                            <div style="font-size: 12px; color: #64748b;">{{ auth()->user()->company->name ?? 'Staff' }}</div>
                        </div>
                        <div style="padding: 8px;">
                            <a href="{{ route('profile.edit') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; font-size: 13px; color: #334155; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-user-circle" style="color: #94a3b8;"></i> My Account
                            </a>
                            <a href="{{ route('profile.edit') }}" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; font-size: 13px; color: #334155; text-decoration: none; border-radius: 6px;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-cog" style="color: #94a3b8;"></i> Settings
                            </a>
                            <hr style="margin: 6px 0; border: none; border-top: 1px solid #e2e8f0;">
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="display: flex; align-items: center; gap: 10px; padding: 8px 12px; font-size: 13px; color: #ef4444; width: 100%; border: none; background: transparent; border-radius: 6px; cursor: pointer; text-align: left;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='transparent'">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- ══ SIDEBAR & CONTENT ══ -->
        <div id="layoutSidenav">
            @include('layouts.sidebar')

            <div id="layoutSidenav_content">
                <section class="home-section">
                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
                </section>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>
    @yield('script')
    @yield('scripts')
    @stack('scripts')
</body>
</html>
