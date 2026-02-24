{{-- resources/views/layouts/volt.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','CodeAkademyX')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            /* MODERN LIGHT THEME (Student/Instructor) */
            --slate-900: #0f172a; /* Dark Text */
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-600: #475569;
            --slate-50:  #f8fafc; /* Light BG */
            --white:     #ffffff;
            
            --primary: #6366f1; /* Indigo 500 */
            --primary-hover: #4f46e5;
            
            --bg-body: var(--slate-50);
            --bg-card: var(--white);
            --text-main: var(--slate-900);
            --text-muted: var(--slate-600);
            --border-color: #e2e8f0; /* Slate 200 */
            
            /* Solid Blue theme for SuperAdmin */
            --sa-primary: #2563eb; /* Blue 600 */
            --sa-secondary: #1d4ed8; /* Blue 700 */
            --sa-gradient: #2563eb; /* Change gradient to solid color */
            --sa-sidebar-active: #1d4ed8;
            --sa-text-muted: #dbeafe; /* Blue 100 */

            /* DROIDDASH THEME (Student) */
            --dd-sidebar-bg: #1b1b2f;      /* Dark Navy Sidebar */
            --dd-sidebar-text: #a0aec0;    /* Dimmed Text */
            --dd-sidebar-hover: #2d2d44;   /* Lighter Navy Hover */
            --dd-accent: #6f42c1;          /* Purple Accent */
            --dd-accent-hover: #5a32a3;
            --dd-bg-body: #f3f4f6;         /* Light Gray Body */
        }

        /* full height */
        html, body {
            height: 100%;
            margin: 0;
            background: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        /* Light background for SuperAdmin */
        body.superadmin-layout {
            background: #f8fafc !important;
            color: #1e293b;
        }

        /* STUDENT LAYOUT OVERRIDES */
        body.student-layout {
            background: var(--dd-bg-body);
        }
        
        /* STUDENT SIDEBAR */
        .sidebar.student-sidebar {
            background: var(--dd-sidebar-bg);
            border-right: none;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }
        
        .sidebar.student-sidebar .brand img {
            /* Ensure logo is visible on dark bg if needed, or use different logo */
            filter: brightness(0) invert(1); 
        }

        .sidebar.student-sidebar .nav-link {
            color: var(--dd-sidebar-text);
            margin-bottom: 0.5rem;
        }

        .sidebar.student-sidebar .nav-link i {
            color: var(--dd-sidebar-text); /* Icons match text */
        }

        .sidebar.student-sidebar .nav-link:hover {
            background: var(--dd-sidebar-hover);
            color: #fff;
        }
        
        .sidebar.student-sidebar .nav-link:hover i {
            color: #fff;
        }

        .sidebar.student-sidebar .nav-link.active {
            background: var(--dd-accent);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.4); /* Purple glow */
        }
        
        .sidebar.student-sidebar .nav-link.active i {
            color: #fff !important;
        }
        
        /* Logout Button Student */
        .sidebar.student-sidebar .btn-logout {
            border-color: rgba(255,255,255,0.1);
            color: var(--dd-sidebar-text);
        }
        .sidebar.student-sidebar .btn-logout:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-color: rgba(255,255,255,0.3);
        }

        /* SIDEBAR - Default (Light Mode for Student/Instructor) */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border-color);
            color: var(--text-main);
            position: fixed;
            left: 0;
            top: 0;
            padding: 1.4rem 1.6rem;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.03);
        }

        /* SIDEBAR - SuperAdmin (Teal/Cyan Gradient) */
        .sidebar.superadmin {
            background: var(--sa-gradient);
            box-shadow: 4px 0 20px rgba(20, 184, 166, 0.2);
            border-right: 0;
            color: #fff;
        }

        /* LOGO */
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
            margin-bottom: 2.5rem;
        }

        .brand img {
            height: 50px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        /* NAV LINKS */
        .nav-link {
            color: var(--slate-600);
            font-size: .95rem;
            font-weight: 600;
            padding: 0.75rem 1rem;
            margin-bottom: 0.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        
        /* Nav Link Icons */
        .nav-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            margin-right: 0.75rem !important; 
            color: #94a3b8; /* Lighter icon default */
            transition: color 0.2s;
        }
        
        .nav-link:hover i, .nav-link.active i {
            color: inherit;
        }

        /* Hover State */
        .nav-link:hover { 
            color: var(--primary);
            background: #f1f5f9; /* Slate 100 */
        }
        
        /* Active State */
        .nav-link.active {
            background: var(--primary);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
        }
        
        .nav-link.active i {
            color: #fff !important;
        }

        /* --- SuperAdmin Overrides for Sidebar --- */
        .sidebar.superadmin .nav-link {
            color: var(--sa-text-muted);
        }
        .sidebar.superadmin .nav-link i {
            color: var(--sa-text-muted);
            opacity: 0.8;
        }
        .sidebar.superadmin .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.1);
        }
        .sidebar.superadmin .nav-link.active {
            background: var(--sa-sidebar-active);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* EXIT Button */
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,.3);
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: rgba(255,255,255,.15);
            border-color: rgba(255,255,255,.5);
        }
        
        .sidebar.superadmin .btn-outline-light:hover {
            background: rgba(255,255,255,.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* MAIN CONTENT */
        .content {
            margin-left: 260px;
            padding: 1.8rem;
            min-height: 100vh;
            background: transparent;
            /* Global Page Animation */
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Disable animation for Superadmin to fix modal/stacking issues */
        .superadmin-layout .content {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }

        .superadmin-layout .content {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    </style>

    @stack('head')
</head>
@php
    $role = auth()->user()->role ?? 'guest';
    $bodyClass = '';
    if($role === 'superadmin') $bodyClass = 'superadmin-layout';
    if($role === 'student')    $bodyClass = 'student-layout';
@endphp
<body class="{{ $bodyClass }}">

{{-- ================= SIDEBAR ================= --}}
<aside class="sidebar {{ $role === 'superadmin' ? 'superadmin' : ($role === 'student' ? 'student-sidebar' : '') }}">

    {{-- LOGO --}}
    <a class="brand"
       href="{{ $role === 'superadmin' ? route('superadmin.dashboard') : route('dashboard') }}">
        <img src="{{ asset('Code.png') }}" alt="Logo">
    </a>

    <ul class="nav flex-column gap-1">
        @if($role === 'superadmin')
            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.dashboard')?'active':'' }}"
                   href="{{ route('superadmin.dashboard') }}">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.users.*')?'active':'' }}"
                   href="{{ route('superadmin.users.index') }}">
                    <i class="bi bi-people me-2"></i> Users
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.instructor_requests.*')?'active':'' }}"
                   href="{{ route('superadmin.instructor_requests.index') }}">
                    <i class="bi bi-person-badge me-2"></i> Instructor Requests
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.courses.*')?'active':'' }}"
                   href="{{ route('superadmin.courses.index') }}">
                    <i class="bi bi-journal-code me-2"></i> Course Review
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.transactions.*')?'active':'' }}"
                   href="{{ route('superadmin.transactions.index') }}">
                    <i class="bi bi-receipt me-2"></i> Transactions
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.enrollments.*')?'active':'' }}"
                   href="{{ route('superadmin.enrollments.index') }}">
                    <i class="bi bi-person-lines-fill me-2"></i> Student Progress
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.reports.*')?'active':'' }}"
                   href="{{ route('superadmin.reports.index') }}">
                    <i class="bi bi-graph-up-arrow me-2"></i> Reports
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('superadmin.settings.*')?'active':'' }}"
                   href="{{ route('superadmin.settings.index') }}">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>
            </li>

        @elseif($role === 'student')

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('dashboard')?'active':'' }}"
                   href="{{ route('dashboard') }}">
                    <i class="bi bi-grid me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('enroll.index')?'active':'' }}"
                   href="{{ route('enroll.index') }}">
                    <i class="bi bi-collection-play me-2"></i> My Courses
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('marketplace')?'active':'' }}"
                   href="{{ route('marketplace') }}">
                    <i class="bi bi-shop me-2"></i> Marketplace
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('progress.index')?'active':'' }}"
                   href="{{ route('progress.index') }}">
                    <i class="bi bi-bar-chart-line me-2"></i> Progress
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('messages.index')?'active':'' }}"
                   href="{{ route('messages.index') }}">
                    <i class="bi bi-chat-dots me-2"></i> Messages
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('certificates.index')?'active':'' }}"
                   href="{{ route('certificates.index') }}">
                    <i class="bi bi-award me-2"></i> My Certificates
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('profile.edit')?'active':'' }}"
                   href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-circle me-2"></i> Profile
                </a>
            </li>

        @endif
    </ul>

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button class="btn btn-logout w-100">
            <i class="bi bi-box-arrow-left me-2"></i> EXIT
        </button>
    </form>
</aside>

<style>
    /* LOGOUT BUTTON STYLES */
    .btn-logout {
        border: 2px solid var(--border-color);
        color: var(--text-muted);
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-logout:hover {
        background: #f1f5f9;
        color: var(--slate-900);
        border-color: #cbd5e1;
    }

    /* SuperAdmin Override */
    .sidebar.superadmin .btn-logout {
        border-color: rgba(255,255,255,.3);
        color: #fff;
    }
    .sidebar.superadmin .btn-logout:hover {
        background: rgba(255,255,255,.15);
        border-color: rgba(255,255,255,.5);
    }
</style>

{{-- ================= MAIN CONTENT ================= --}}
<main class="content">
    @yield('content')
</main>

{{-- JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('modals')
@stack('scripts')
</body>
</html>
