<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @hasSection('title')
            @yield('title') - {{ config('app.name', 'CodeAkademyX') }}
        @else
            {{ config('app.name', 'CodeAkademyX') }}
        @endif
    </title>

    {{-- Volt + Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/@themesberg/volt-bootstrap-5-dashboard@latest/dist/css/volt.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"/>

    <style>
        :root {
            --va-bg: #f8eef4;
            --va-purple: #6a2bbf;
            --va-purple-light: #9a5cff;
        }
        body {
            background: var(--va-bg);
            font-family: 'Inter', sans-serif;
        }
        .neon-title {
            color: var(--va-purple);
            letter-spacing: .07em;
            font-weight: 600;
        }
        .volt-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold neon-title" href="{{ url('/') }}">
                <i class="bi bi-lightning-charge-fill text-warning"></i> CodeAkademyX
            </a>

            <div class="d-flex align-items-center">
                @auth
                    <span class="me-3 fw-semibold">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    {{-- JS vendor --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/@themesberg/volt-bootstrap-5-dashboard@latest/dist/js/volt.js"></script>

    {{-- tempat script tambahan dari setiap halaman (termasuk checkout Midtrans) --}}
    @stack('scripts')
</body>
</html>
