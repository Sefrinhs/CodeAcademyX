@extends('layouts.volt')

@section('title','Superadmin • Instructor Requests')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .requests-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .requests-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .requests-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .requests-header::before {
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-left {
        flex: 1;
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
        margin-bottom: 0;
    }

    /* Filter Form */
    .filter-form {
        position: relative;
        z-index: 1;
    }

    .filter-form select {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 180px;
    }

    .filter-form select:focus {
        outline: none;
        background: white;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3);
    }

    /* Alert Messages */
    .alert-custom {
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 500;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .alert-custom i {
        margin-right: 0.75rem;
        font-size: 1.2rem;
    }

    .alert-success-custom {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-danger-custom {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    .alert-custom .btn-close {
        background: transparent;
        border: none;
        font-size: 1.25rem;
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.2s;
    }

    .alert-custom .btn-close:hover {
        opacity: 1;
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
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
        padding: 1rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1.25rem 1.5rem;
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

    /* Applicant Info */
    .applicant-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .applicant-expertise {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Course Info */
    .course-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .course-category {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.approved {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge.default {
        background: #e2e8f0;
        color: #475569;
    }

    /* Row Number */
    .row-number {
        font-weight: 600;
        color: #64748b;
        font-size: 0.9rem;
    }

    /* Action Button */
    .action-btn {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        color: #64748b;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .action-btn:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }

    /* Table Footer */
    .table-footer {
        padding: 1.5rem 2rem;
        background: #f8fafc;
        border-top: 2px solid #e2e8f0;
        display: flex;
        justify-content: center;
    }

    /* Pagination Styling */
    .pagination {
        margin: 0;
        gap: 0.5rem;
    }

    .pagination .page-link {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        color: #64748b;
        padding: 0.5rem 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .pagination .page-link:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #cbd5e1;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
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
        .requests-container {
            padding: 1.5rem 0.75rem;
        }

        .requests-header {
            padding: 2rem 1.5rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-form select {
            width: 100%;
        }

        .custom-table {
            font-size: 0.85rem;
        }

        .custom-table thead th,
        .custom-table tbody td {
            padding: 0.875rem 1rem;
        }
    }

    /* Hide some columns on mobile */
    @media (max-width: 768px) {
        .custom-table .hide-mobile {
            display: none;
        }
    }
</style>

<div class="requests-container">
    <div class="requests-wrapper">

        {{-- Header with Filter --}}
        <div class="requests-header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-badge">
                        <i class="bi bi-person-check me-1"></i>
                        Application Management
                    </div>
                    <h1 class="header-title">👨‍🏫 Instructor Requests</h1>
                    <p class="header-subtitle">Manage and review instructor applications from prospective teachers</p>
                </div>

                {{-- Filter Form --}}
                <form method="GET" class="filter-form">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                        <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Approved</option>
                        <option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Rejected</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('ok'))
            <div class="alert-custom alert-success-custom">
                <div>
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('ok') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">×</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-custom alert-danger-custom">
                <div>
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">×</button>
            </div>
        @endif

        {{-- Requests Table --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant</th>
                            <th class="hide-mobile">Email</th>
                            <th>Course Title</th>
                            <th>Status</th>
                            <th class="hide-mobile">Submitted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                {{-- Row Number --}}
                                <td>
                                    <span class="row-number">
                                        {{ $loop->iteration + ($applications->currentPage()-1)*$applications->perPage() }}
                                    </span>
                                </td>

                                {{-- Applicant --}}
                                <td>
                                    <div class="applicant-name">{{ $app->name }}</div>
                                    <div class="applicant-expertise">{{ $app->expertise ?: '-' }}</div>
                                </td>

                                {{-- Email --}}
                                <td class="hide-mobile">{{ $app->email }}</td>

                                {{-- Course --}}
                                <td>
                                    <div class="course-title">{{ Str::limit($app->course_title, 40) }}</div>
                                    @if($app->course_category)
                                        <div class="course-category">{{ $app->course_category }}</div>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td>
                                    @php
                                        $badgeClass = [
                                            'pending'  => 'pending',
                                            'approved' => 'approved',
                                            'rejected' => 'rejected',
                                        ][$app->status] ?? 'default';
                                    @endphp
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>

                                {{-- Submitted At --}}
                                <td class="hide-mobile">{{ $app->created_at?->format('Y-m-d H:i') }}</td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <a href="{{ route('superadmin.instructor_requests.show', $app) }}"
                                       class="action-btn">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p style="margin: 0; font-size: 0.95rem;">No instructor applications found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($applications instanceof \Illuminate\Pagination\AbstractPaginator && $applications->hasPages())
                <div class="table-footer">
                    {{ $applications->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
