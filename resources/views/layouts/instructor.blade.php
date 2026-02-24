{{-- resources/views/layouts/instructor.blade.php --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','Instructor • CodeAkademyX')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ===== MODERN LIGHT THEME - DARK BLUE ===== */
        :root {
            --blue-primary: #003366; /* Deep Ocean Blue */
            --blue-dark: #002244;
            --bg-light: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        /* ===== GLOBAL ===== */
        body {
            background: var(--bg-light);
            color: var(--text-dark);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Inter", sans-serif;
            margin: 0;
            padding: 0;
        }

        a {
            text-decoration: none;
        }

        /* ===== SIDEBAR WITH DARK BLUE ===== */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--blue-primary);
            color: #fff;
            position: fixed;
            inset: 0 auto 0 0;
            padding: 2rem 1.5rem;
            box-shadow: 4px 0 20px rgba(0, 51, 102, 0.15);
            z-index: 1000;
        }

        .brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 0.02em;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .brand i {
            color: #fbbf24;
            font-size: 1.75rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .sidebar .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1rem;
        }

        .nav {
            gap: 0.5rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 24px;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(4px);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar form button.btn {
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            font-weight: 600;
            padding: 0.875rem 1.25rem;
            transition: all 0.2s ease;
        }

        .sidebar form button.btn:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .sidebar form button.btn i {
            margin-right: 0.5rem;
        }

        /* ===== CONTENT AREA ===== */
        .content {
            margin-left: 260px;
            padding: 0;
            background: var(--bg-light);
            min-height: 100vh;
        }

        .content > .d-flex {
            display: none !important; /* Hide old header */
        }

        h1.h5 {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* ===== SEARCHBAR (HIDDEN FOR NOW) ===== */
        .searchbar {
            display: none;
        }

        /* ===== RESET CARD & FORM STYLING ===== */
        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            color: var(--text-dark);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card .card-body {
            background: transparent;
        }

        .form-control,
        .form-select,
        .input-group-text {
            background-color: white;
            border: 2px solid #e2e8f0;
            color: var(--text-dark);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue-primary);
            box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
        }

        label {
            font-size: 0.9rem;
            color: #475569;
            font-weight: 600;
        }

        /* Table styling */
        .table {
            color: var(--text-dark);
        }

        .table thead tr {
            border-bottom-color: #e2e8f0;
        }

        .table tbody tr {
            border-color: #f1f5f9;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--blue-primary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--blue-dark);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .content {
                margin-left: 0;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Apply animations to content */
        .content {
            animation: fadeIn 0.6s ease-out;
        }

        .sidebar {
            animation: slideInLeft 0.5s ease-out;
        }

        .card, .section-card {
            animation: fadeIn 0.8s ease-out;
            animation-fill-mode: both;
        }

        /* Stagger animation for multiple cards */
        .card:nth-child(1), 
        .section-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .card:nth-child(2),
        .section-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .card:nth-child(3),
        .section-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        /* Smooth transitions for interactive elements */
        .btn, .nav-link, a {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
    </style>

    @stack('head')
</head>
<body>

    {{-- SIDEBAR INSTRUCTOR --}}
    <aside class="sidebar d-flex flex-column">
        <a href="{{ route('instructor.dashboard') }}" class="brand mb-4 d-inline-flex align-items-center">
            <img src="{{ asset('Code.png') }}" alt="CodeAkademyX" style="height: 40px; width: auto;">
        </a>

        <div class="mb-2 text-uppercase small text-muted">Instructor Menu</div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('instructor.dashboard') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('instructor.courses.index') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('instructor.courses.index') ? 'active' : '' }}">
                    <i class="bi bi-journal-code me-2"></i> Course Saya
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('instructor.courses.create') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('instructor.courses.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle me-2"></i> Buat Course Baru
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('instructor.courses.students', ['course' => 1]) }}"
                   class="nav-link px-3 py-2 d-none">
                    {{-- contoh menu lain kalau nanti butuh --}}
                    <i class="bi bi-people me-2"></i> Siswa Saya
                </a>
            </li>

            {{-- kalau mau link ke profile umum --}}
            <li class="nav-item mt-2">
                <a href="{{ route('profile.edit') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle me-2"></i> Profil Akun
                </a>
            </li>
        </ul>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Logout
            </button>
        </form>
    </aside>

    {{-- CONTENT AREA --}}
    <main class="content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h5 mb-0">@yield('page','Instructor Dashboard')</h1>

            <div class="input-group searchbar">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" placeholder="Search">
            </div>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
