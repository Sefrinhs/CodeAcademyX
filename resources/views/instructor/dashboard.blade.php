@extends('layouts.instructor')

@section('title', 'Instructor Dashboard')

@section('content')

<style>
    /* ===== MODERN DASHBOARD - MATCHING PROFILE THEME ===== */
    .dashboard-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .dashboard-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Hero Header */
    .dashboard-hero {
        background: var(--blue-primary);
        border-radius: 20px;
        padding: 3rem 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 51, 102, 0.4);
        position: relative;
        overflow: hidden;
        animation: slideInDown 0.6s ease-out;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.2s; }
    .stat-card:nth-child(2) { animation-delay: 0.3s; }
    .stat-card:nth-child(3) { animation-delay: 0.4s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stat-card:hover {
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        transform: translateY(-6px) scale(1.02);
    }

    .stat-content h3 {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-caption {
        font-size: 0.85rem;
        color: #94a3b8;
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .stat-icon-blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: var(--blue-primary);
    }

    .stat-icon-green {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #059669;
    }

    .stat-icon-yellow {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #d97706;
    }

    /* Recent Courses Section */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .section-subtitle {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    .btn-view-all {
        background: var(--blue-primary);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-view-all:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    /* Course Table */
    .course-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .course-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #e2e8f0;
    }    

    .course-table thead th:first-child {
        border-radius: 10px 0 0 0;
    }

    .course-table thead th:last-child {
        border-radius: 0 10px 0 0;
    }

    .course-table tbody tr {
        transition: all 0.2s ease;
    }

    .course-table tbody tr:hover {
        background: #f8fafc;
    }

    .course-table tbody td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
    }

    .course-title-cell {
        font-weight: 600;
        color: #1e293b;
    }

    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .status-published {
        background: #d1fae5;
        color: #065f46;
    }

    .status-draft {
        background: #e2e8f0;
        color: #475569;
    }

    .status-archived {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.2s ease;
        margin-right: 0.5rem;
    }

    .action-btn i {
        margin-right: 0.4rem;
    }

    .action-btn-edit {
        background: #ede9fe;
        color: #6d28d9;
    }

    .action-btn-edit:hover {
        background: #ddd6fe;
        color: #6d28d9;
    }

    .action-btn-students {
        background: #dbeafe;
        color: var(--blue-primary);
    }

    .action-btn-students:hover {
        background: #bfdbfe;
        color: var(--blue-primary);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        background: var(--blue-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: white;
    }

    .empty-state h4 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: #64748b;
        margin-bottom: 1.5rem;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .dashboard-container {
            padding: 1.5rem 0.75rem;
        }

        .dashboard-hero {
            padding: 2rem 1.5rem;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-stats {
            flex-direction: column;
            gap: 1rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 1.75rem;
        }

        .course-table {
            font-size: 0.85rem;
        }

        .course-table thead th,
        .course-table tbody td {
            padding: 0.75rem 1rem;
        }

        .action-btn {
            padding: 0.4rem 0.75rem;
            font-size: 0.8rem;
        }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-wrapper">

        {{-- Hero Header --}}
        <div class="dashboard-hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="bi bi-lightning-charge-fill me-1"></i>
                    Instructor Dashboard
                </div>
                <h1 class="hero-title">👋 Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="hero-subtitle">Kelola course, pantau siswa, dan kembangkan kelas Anda di CodeAkademyX</p>
                
                <a href="{{ route('instructor.courses.create') }}" class="btn-hero">
                    <i class="bi bi-plus-circle-fill"></i>
                    Buat Course Baru
                </a>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="stats-grid">
            {{-- Total Courses --}}
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Total Course</h3>
                    <div class="stat-value">{{ $totalCourses ?? 0 }}</div>
                    <p class="stat-caption">Semua course yang Anda ajar</p>
                </div>
                <div class="stat-icon stat-icon-blue">
                    <i class="bi bi-journal-code"></i>
                </div>
            </div>

            {{-- Total Students --}}
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Total Siswa</h3>
                    <div class="stat-value">{{ $totalStudents ?? 0 }}</div>
                    <p class="stat-caption">Akumulasi murid di semua course</p>
                </div>
                <div class="stat-icon stat-icon-green">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>

            {{-- Revenue --}}
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Pendapatan</h3>
                    <div class="stat-value">Rp {{ number_format($estimatedRevenue ?? 0, 0, ',', '.') }}</div>
                    <p class="stat-caption">Estimasi dari course berbayar</p>
                </div>
                <div class="stat-icon stat-icon-yellow">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>

        {{-- Recent Courses Section --}}
        <div class="section-card">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Course Terbaru</h2>
                    <p class="section-subtitle">Ringkasan course yang Anda buat beserta statusnya</p>
                </div>
                <a href="{{ route('instructor.courses.index') }}" class="btn-view-all">
                    Lihat Semua
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="course-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Judul Course</th>
                            <th>Kategori</th>
                            <th>Level</th>
                            <th>Jumlah Siswa</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCourses ?? [] as $course)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="course-title-cell">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded overflow-hidden flex-shrink-0" style="width: 50px; height: 35px; background: #f1f5f9; border: 1px solid #e2e8f0;">
                                            @if($course->thumbnail)
                                                <img src="{{ asset('storage/' . $course->thumbnail) }}" class="w-100 h-100 object-fit-cover" alt="{{ $course->title }}">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                                    <i class="bi bi-image" style="font-size: 0.9rem;"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <span class="fw-semibold">{{ $course->title }}</span>
                                    </div>
                                </td>
                                <td>{{ $course->category ?? '-' }}</td>
                                <td>{{ $course->level ?? '-' }}</td>
                                <td>{{ $course->enrollments_count ?? 0 }}</td>
                                <td>
                                    @php
                                        $statusClass = match ($course->status) {
                                            'published' => 'status-published',
                                            'archived' => 'status-archived',
                                            default => 'status-draft',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($course->status ?? 'draft') }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('instructor.courses.edit', $course) }}" class="action-btn action-btn-edit">
                                        <i class="bi bi-pencil-fill"></i>
                                        Edit
                                    </a>
                                    <a href="{{ route('instructor.courses.students', $course) }}" class="action-btn action-btn-students">
                                        <i class="bi bi-people-fill"></i>
                                        Siswa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-book"></i>
                                        </div>
                                        <h4>Belum Ada Course</h4>
                                        <p>Mulai berbagi pengetahuan dengan membuat course pertama Anda!</p>
                                        <a href="{{ route('instructor.courses.create') }}" class="btn-view-all">
                                            <i class="bi bi-plus-circle-fill me-2"></i>
                                            Buat Course Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
