@extends('layouts.volt')

@section('title','Superadmin • Dashboard')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .dashboard-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .dashboard-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .dashboard-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .header-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .header-subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    /* KPI Cards */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .kpi-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #2563eb;
    }

    .kpi-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .kpi-icon.users {
        background: #2563eb;
        color: white;
    }

    .kpi-icon.courses {
        background: #1e40af;
        color: white;
    }

    .kpi-icon.revenue {
        background: #1e3a8a;
        color: white;
    }

    .kpi-icon.reviews {
        background: #3b82f6;
        color: white;
    }

    .kpi-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .kpi-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }

    .kpi-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .kpi-badge.success {
        background: #d1fae5;
        color: #065f46;
    }

    .kpi-badge.info {
        background: #dbeafe;
        color: #1e40af;
    }

    .kpi-badge.warning {
        background: #fef3c7;
        color: #92400e;
    }

    .kpi-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .kpi-footer {
        font-size: 0.85rem;
        color: #94a3b8;
    }

    /* Content Cards */
    .content-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        height: 100%;
    }

    .card-header-custom {
        padding: 1.5rem 1.75rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .card-badge {
        background: #f8fafc;
        color: #64748b;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .card-body-custom {
        padding: 1.75rem;
    }

    /* Table Styling */
    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        padding: 0.875rem 1rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1rem;
        color: #1e293b;
        border-top: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .rank-badge {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #2563eb;
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .course-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .course-status {
        font-size: 0.8rem;
        color: #64748b;
    }

    .enrollment-count {
        font-weight: 700;
        color: #2563eb;
        font-size: 1.1rem;
    }

    /* Role Distribution */
    .role-item {
        margin-bottom: 1.25rem;
    }

    .role-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .role-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
    }

    .role-stats {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
    }

    .role-progress {
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .role-progress-bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .role-progress-bar.superadmin {
        background: #2563eb;
    }

    .role-progress-bar.instructor {
        background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
    }

    .role-progress-bar.student {
        background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
    }

    /* Activity Feed */
    .activity-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-icon.primary {
        background: #dbeafe;
        color: #1e40af;
    }

    .activity-icon.success {
        background: #d1fae5;
        color: #065f46;
    }

    .activity-icon.warning {
        background: #fef3c7;
        color: #92400e;
    }

    .activity-content {
        flex: 1;
    }

    .activity-text {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        font-size: 0.8rem;
        color: #94a3b8;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
        display: block;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .dashboard-container {
            padding: 1.5rem 0.75rem;
        }

        .dashboard-header {
            padding: 2rem 1.5rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .kpi-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .kpi-card {
            padding: 1.25rem;
        }

        .kpi-value {
            font-size: 1.5rem;
        }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-wrapper">

        {{-- Header --}}
        <div class="dashboard-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-speedometer2 me-1"></i>
                    Dashboard Overview
                </div>
                <h1 class="header-title">🎯 SuperAdmin Dashboard</h1>
                <p class="header-subtitle">Platform performance summary & recent activities</p>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="kpi-grid">
            {{-- Total Users --}}
            <div class="kpi-card">
                <div class="kpi-icon users">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kpi-label">Total Users</div>
                <div class="kpi-value">{{ number_format($totalUsers, 0, ',', '.') }}</div>
                <div class="kpi-badge success">
                    +{{ number_format($newUsersLast30, 0, ',', '.') }} new
                </div>
                <div class="kpi-footer">Registrations in last 30 days</div>
            </div>

            {{-- Active Courses --}}
            <div class="kpi-card">
                <div class="kpi-icon courses">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="kpi-label">Active Courses</div>
                <div class="kpi-value">{{ number_format($activeCourses, 0, ',', '.') }}</div>
                <div class="kpi-badge info">
                    {{ number_format($totalCourses, 0, ',', '.') }} total
                </div>
                <div class="kpi-footer">Published courses available</div>
            </div>

            {{-- Monthly Revenue --}}
            <div class="kpi-card">
                <div class="kpi-icon revenue">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="kpi-label">Monthly Revenue</div>
                <div class="kpi-value">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-badge warning">
                    Total: Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                </div>
                <div class="kpi-footer">Current month & cumulative total</div>
            </div>

            {{-- Pending Reviews --}}
            <div class="kpi-card">
                <div class="kpi-icon reviews">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="kpi-label">Pending Reviews</div>
                <div class="kpi-value">{{ number_format($pendingReviews, 0, ',', '.') }}</div>
                <div class="kpi-badge danger">
                    {{ number_format($totalEnrollments, 0, ',', '.') }} enrollments
                </div>
                <div class="kpi-footer">Courses awaiting approval</div>
            </div>
        </div>

        {{-- Content Row --}}
        <div class="row g-3">

            {{-- Top Courses --}}
            <div class="col-lg-8">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h6 class="card-title">🏆 Top Courses by Enrollment</h6>
                        <span class="card-badge">
                            {{ $topCourses->count() }} courses
                        </span>
                    </div>
                    <div class="card-body-custom">
                        @if($topCourses->isEmpty())
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p style="margin: 0;">No course data available yet</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Thumbnail</th>
                                            <th>Course</th>
                                            <th>Instructor</th>
                                            <th class="text-end">Enrollments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topCourses as $idx => $c)
                                            <tr>
                                                <td>
                                                    <span class="rank-badge">{{ $idx + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="course-thumb-preview shadow-sm" style="width: 60px; height: 40px; border-radius: 6px; overflow: hidden; background: #f1f5f9;">
                                                        @if($c->thumbnail)
                                                            <img src="{{ asset('storage/' . $c->thumbnail) }}" 
                                                                 class="w-100 h-100 object-fit-cover">
                                                        @else
                                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                <i class="bi bi-image" style="font-size: 1rem;"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="course-title">
                                                        {{ $c->title ?? 'Untitled' }}
                                                    </div>
                                                    <div class="course-status">
                                                        Status: {{ ucfirst($c->status ?? '-') }}
                                                    </div>
                                                </td>
                                                <td>
                                                    {{ optional($c->instructor)->name ?? '-' }}
                                                </td>
                                                <td class="text-end">
                                                    <span class="enrollment-count">
                                                        {{ number_format($c->enrollments_count, 0, ',', '.') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="col-lg-4">

                {{-- User by Role --}}
                <div class="content-card mb-3">
                    <div class="card-header-custom">
                        <h6 class="card-title">👥 User by Role</h6>
                    </div>
                    <div class="card-body-custom">
                        @php
                            $roles = ['superadmin','instructor','student'];
                            $labels = [
                                'superadmin' => 'Superadmin',
                                'instructor' => 'Instructor',
                                'student'    => 'Student',
                            ];
                        @endphp

                        @foreach($roles as $r)
                            @php
                                $count = $roleStats[$r] ?? 0;
                                $percent = $totalUsers > 0
                                    ? round(($count / $totalUsers) * 100)
                                    : 0;
                            @endphp
                            <div class="role-item">
                                <div class="role-header">
                                    <span class="role-label">{{ $labels[$r] }}</span>
                                    <span class="role-stats">{{ $count }} ({{ $percent }}%)</span>
                                </div>
                                <div class="role-progress">
                                    <div class="role-progress-bar {{ $r }}" 
                                         style="width: {{ $percent }}%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($totalUsers === 0)
                            <div class="text-muted small mt-2">
                                No users registered yet.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Latest Activities --}}
                <div class="content-card">
                    <div class="card-header-custom">
                        <h6 class="card-title">⚡ Latest Activities</h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="activity-item">
                            <div class="activity-icon primary">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">New user registered</div>
                                <div class="activity-time">A few minutes ago</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon success">
                                <i class="bi bi-journal-check"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">1 new course published</div>
                                <div class="activity-time">Today</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon warning">
                                <i class="bi bi-cash-coin"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">Payment successfully recorded</div>
                                <div class="activity-time">Just now</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
