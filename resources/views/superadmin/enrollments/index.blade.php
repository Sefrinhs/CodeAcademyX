@extends('layouts.volt')

@section('title', 'Superadmin • Student Progress')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .progress-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .progress-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .progress-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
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
    }

    /* Filter Form */
    .filter-form {
        position: relative;
        z-index: 10;
        display: flex;
        gap: 1.25rem;
        flex-wrap: wrap;
        align-items: center;
        background: rgba(255, 255, 255, 0.15);
        padding: 1.25rem;
        border-radius: 16px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .filter-group, .search-group {
        position: relative;
        display: flex;
        align-items: center;
        flex: 1;
        min-width: 280px;
    }

    .filter-icon, .search-icon {
        position: absolute;
        left: 1.25rem;
        color: #2563eb;
        font-size: 1.1rem;
        z-index: 1;
    }

    .filter-form select,
    .filter-form input[type="text"] {
        width: 100%;
        background: white !important;
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 0.875rem 1rem 0.875rem 3rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .filter-form select:focus,
    .filter-form input[type="text"]:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.2);
    }

    .search-btn {
        position: absolute;
        right: 0.5rem;
        background: #2563eb;
        color: white;
        border: none;
        padding: 0.5rem 1.25rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        padding: 1.25rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1.25rem 1.5rem;
        color: #1e293b;
        border-top: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Progress Bar */
    .pg-bar-container {
        width: 100%;
        max-width: 200px;
        height: 10px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .pg-bar-fill {
        height: 100%;
        background: #2563eb;
        border-radius: 10px;
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .pg-text {
        font-weight: 800;
        color: #2563eb;
        font-size: 0.95rem;
    }

    .reset-link {
        color: white;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .reset-link:hover {
        background: rgba(255,255,255,0.3);
        color: white;
    }
</style>

<div class="progress-container">
    <div class="progress-wrapper">

        {{-- Header --}}
        <div class="progress-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-graph-up me-2"></i> Learning Analytics
                </div>
                <h1 class="header-title">👨‍🎓 Student Progress Monitoring</h1>
                <p class="mb-4 opacity-90">Real-time tracking of student engagement and course completion across the platform</p>

                {{-- Filter Form --}}
                <form action="{{ route('superadmin.enrollments.index') }}" method="GET" class="filter-form">
                    <div class="filter-group">
                        <i class="bi bi-book filter-icon"></i>
                        <select name="course_id" onchange="this.form.submit()">
                            <option value="">Semua Course</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ $courseId == $c->id ? 'selected' : '' }}>
                                    {{ $c->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-group">
                        <i class="bi bi-search search-icon"></i>
                        <input
                            type="text"
                            name="q"
                            placeholder="Cari nama atau email siswa..."
                            value="{{ $search }}"
                        >
                        <button type="submit" class="search-btn">
                            Search
                        </button>
                    </div>

                    @if($search || $courseId)
                        <a href="{{ route('superadmin.enrollments.index') }}" class="reset-link">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Enrolled Course</th>
                            <th>Enrolled At</th>
                            <th>Learning Progress</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $en)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $en->user->name ?? '-' }}</div>
                                            <div class="small text-muted font-monospace">{{ $en->user->email ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $en->course->title ?? '-' }}</div>
                                    <div class="small text-muted">by {{ $en->course->instructor->name ?? 'Unknown' }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-secondary">{{ $en->created_at->format('d M Y') }}</div>
                                    <div class="small text-muted">{{ $en->created_at->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div class="pg-bar-container shadow-sm border">
                                        <div class="pg-bar-fill" style="width: {{ $en->progress_percent }}%"></div>
                                    </div>
                                    <div class="pg-text">
                                        {{ $en->progress_percent }}% 
                                        <span class="text-muted small fw-normal">({{ $en->completed_count }}/{{ $en->total_lessons }} Lessons)</span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('superadmin.courses.show', $en->course_id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-5">
                                    <div class="text-center py-5">
                                        <i class="bi bi-search display-1 text-muted opacity-25 mb-4"></i>
                                        <h4 class="text-muted">No student progress data found</h4>
                                        <p class="text-muted">Try adjusting your filters or search terms.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($enrollments->hasPages())
                <div class="table-footer p-4 border-top">
                    <div class="text-muted small fw-bold">
                        Showing {{ $enrollments->firstItem() }} to {{ $enrollments->lastItem() }} of {{ $enrollments->total() }} results
                    </div>
                    <div>
                        {{ $enrollments->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
