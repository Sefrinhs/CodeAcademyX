<!-- resources/views/layouts/partials/instructor-sidebar.blade.php -->

<nav class="navbar navbar-vertical navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand py-3 px-4" href="{{ route('instructor.dashboard') }}">
            <span class="brand-text fw-bold text-white">CodeAkademyX</span>
            <div class="small text-muted">Instructor Panel</div>
        </a>

        <!-- Toggler (mobile) -->
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Sidebar Menu -->
        <div class="collapse navbar-collapse" id="sidebarMenu">
            <ul class="navbar-nav flex-column mt-4">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center 
                        {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}"
                       href="{{ route('instructor.dashboard') }}">
                        <span class="sidebar-icon me-2"><i class="bi bi-speedometer2"></i></span>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>

                <!-- My Courses -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center
                        {{ request()->routeIs('instructor.courses.*') ? 'active' : '' }}"
                       href="{{ route('instructor.courses.index') }}">
                        <span class="sidebar-icon me-2"><i class="bi bi-journal-code"></i></span>
                        <span class="sidebar-text">My Courses</span>
                    </a>
                </li>

                <!-- Create Course -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center
                        {{ request()->routeIs('instructor.courses.create') ? 'active' : '' }}"
                       href="{{ route('instructor.courses.create') }}">
                        <span class="sidebar-icon me-2"><i class="bi bi-plus-circle"></i></span>
                        <span class="sidebar-text">Create Course</span>
                    </a>
                </li>

                <!-- Partnership Menu -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center 
                        {{ request()->routeIs('partnerships.*') ? 'active' : '' }}"
                       href="{{ route('partnerships.index') }}">
                        <span class="sidebar-icon me-2"><i class="bi bi-people"></i></span>
                        <span class="sidebar-text">Partnerships</span>
                    </a>
                </li>

                <hr class="text-secondary">

                <!-- Logout -->
                <li class="nav-item mt-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="nav-link d-flex align-items-center text-danger bg-transparent border-0"
                                style="width:100%; text-align:left;">
                            <span class="sidebar-icon me-2"><i class="bi bi-box-arrow-right"></i></span>
                            <span class="sidebar-text">Logout</span>
                        </button>
                    </form>
                </li>

            </ul>
        </div>

    </div>
</nav>
