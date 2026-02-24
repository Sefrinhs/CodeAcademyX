@extends('layouts.volt')

@section('title','Superadmin • Course Review')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .courses-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .courses-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .courses-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .courses-header::before {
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
        margin-bottom: 1.5rem;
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

    .search-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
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

    /* Course Cards */
    .course-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
    }

    .course-thumbnail {
        position: relative;
        width: 100%;
        padding-top: 56.25%; /* 16:9 ratio */
        background: #e2e8f0;
        overflow: hidden;
    }

    .course-thumbnail img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .course-thumbnail .placeholder {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #cbd5e1;
    }

    .course-thumbnail .placeholder i {
        font-size: 3rem;
    }

    .course-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .course-info {
        flex: 1;
        margin-right: 1rem;
    }

    .course-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .course-instructor {
        font-size: 0.9rem;
        color: #64748b;
        margin-bottom: 0.5rem;
    }

    .course-price {
        font-size: 1rem;
        font-weight: 700;
    }

    .course-price.free {
        color: #10b981;
    }

    .course-price.paid {
        color: #2563eb;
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
        white-space: nowrap;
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

    /* Action Buttons */
    .course-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 2px solid #e2e8f0;
    }

    .action-btn {
        flex: 1;
        padding: 0.625rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
    }

    .action-btn.reject {
        background: #fee2e2;
        border: 2px solid #fecaca;
        color: #991b1b;
    }

    .action-btn.reject:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
        transform: translateY(-2px);
    }

    .action-btn.preview {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        color: #64748b;
    }

    .action-btn.preview:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
        transform: translateY(-2px);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
        display: block;
    }

    .empty-state p {
        font-size: 1.1rem;
        margin: 0;
    }

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
        padding: 1.5rem 2rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 500;
    }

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

    /* Responsive */
    @media (max-width: 992px) {
        .courses-container {
            padding: 1.5rem 0.75rem;
        }

        .courses-header {
            padding: 2rem 1.5rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-form select,
        .filter-form input[type="text"] {
            width: 100%;
        }

        .pagination-wrapper {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="courses-container">
    <div class="courses-wrapper">

        {{-- Header with Filters --}}
        <div class="courses-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-journal-check me-1"></i>
                    Course Management
                </div>
                <h1 class="header-title">📚 Course Review</h1>
                <p class="header-subtitle">Review and manage courses submitted by instructors</p>

                {{-- Filter Form --}}
                <form method="GET" class="filter-form" id="filter-form">
                    <div class="filter-group">
                        <i class="bi bi-funnel-fill filter-icon"></i>
                        <select name="status" onchange="this.form.submit()">
                            @php $status = request('status', 'all'); @endphp
                            <option value="" {{ $status === 'all' ? 'selected' : '' }}>
                                All Status ({{ $counts['all'] ?? 0 }})
                            </option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                                Pending ({{ $counts['pending'] ?? 0 }})
                            </option>
                            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>
                                Published ({{ $counts['published'] ?? 0 }})
                            </option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>
                                Rejected ({{ $counts['rejected'] ?? 0 }})
                            </option>
                            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>
                                Draft ({{ $counts['draft'] ?? 0 }})
                            </option>
                            <option value="archived" {{ $status === 'archived' ? 'selected' : '' }}>
                                Archived ({{ $counts['archived'] ?? 0 }})
                            </option>
                        </select>
                    </div>

                    <div class="search-group">
                        <i class="bi bi-search search-icon"></i>
                        <input
                            type="text"
                            name="q"
                            placeholder="Search course title..."
                            value="{{ request('q') }}"
                        >
                        <button type="submit" class="search-btn">
                            Search
                        </button>
                    </div>

                    @if(request('q') || (request('status') && request('status') !== 'all'))
                        <a href="{{ route('superadmin.courses.index') }}" class="reset-link">
                            <i class="bi bi-x-circle"></i> Reset All
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- Course Grid --}}
        <div class="row g-3">
            @forelse($courses as $course)
                @php
                    // badge status
                    $badgeClass = 'default';
                    $badgeLabel = ucfirst($course->status ?? '-');

                    if ($course->status === 'pending') {
                        $badgeClass = 'pending';
                    } elseif ($course->status === 'approved') {
                        $badgeClass = 'approved';
                    } elseif ($course->status === 'rejected') {
                        $badgeClass = 'rejected';
                    }
                @endphp

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="course-card">
                        {{-- Thumbnail --}}
                        <div class="course-thumbnail">
                            @if(!empty($course->thumbnail))
                                <img src="{{ asset('storage/'.$course->thumbnail) }}"
                                     alt="Thumbnail {{ $course->title }}">
                            @else
                                <div class="placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>

                        {{-- Body --}}
                        <div class="course-body">
                            <div class="course-header">
                                <div class="course-info">
                                    <h6 class="course-title">
                                        {{ Str::limit($course->title, 50) }}
                                    </h6>
                                    <div class="course-instructor">
                                        by {{ $course->instructor->name ?? 'Unknown Instructor' }}
                                    </div>
                                    <div class="course-price {{ (float)($course->price ?? 0) == 0 ? 'free' : 'paid' }}">
                                        @if((float)($course->price ?? 0) == 0)
                                            Free
                                        @else
                                            Rp {{ number_format($course->price, 0, ',', '.') }}
                                        @endif
                                    </div>
                                </div>

                                <span class="status-badge {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </div>

                            {{-- Actions --}}
                            <div class="course-actions">
                                {{-- Detail Button --}}
                                <a href="{{ route('superadmin.courses.show', $course) }}" 
                                   class="action-btn" 
                                   style="flex: 1; background: #1e40af; color: white; border: none;">
                                    <i class="bi bi-eye-fill"></i>
                                    Detail
                                </a>

                                {{-- Edit Button --}}
                                <a href="{{ route('superadmin.courses.edit', $course) }}" 
                                   class="action-btn" 
                                   style="flex: 1; background: var(--sa-gradient); color: white; border: none;">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                {{-- Approve --}}
                                <form action="{{ route('superadmin.courses.approve', $course->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Approve and publish this course?');"
                                      style="flex: 1;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="action-btn" 
                                            style="width: 100%; background: #0d9488; color: white; border: none;">
                                        <i class="bi bi-check-lg"></i>
                                        Approve
                                    </button>
                                </form>
                            </div>

                            <div class="course-actions" style="border-top: none; padding-top: 0.5rem;">
                                {{-- Reject --}}
                                <form action="{{ route('superadmin.courses.reject', $course->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Reject this course?');"
                                      style="flex: 1;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="action-btn" 
                                            style="width: 100%; background: #ea580c; color: white; border: none;">
                                        <i class="bi bi-x-lg"></i>
                                        Reject
                                    </button>
                                </form>

                                {{-- DELETE Button --}}
                                <button type="button" 
                                        onclick="confirmDelete({{ $course->id }}, '{{ addslashes($course->title) }}')"
                                        class="action-btn" 
                                        style="flex: 0.5; background: #be123c; color: white; border: none;">
                                    <i class="bi bi-trash"></i>
                                </button>

                                {{-- Preview --}}
                                <a href="{{ route('courses.show', $course->id) }}"
                                   target="_blank"
                                   class="action-btn preview"
                                   style="flex: 1.5; background: #334155; color: white; border: none;">
                                    <i class="bi bi-eye"></i>
                                    Preview
                                </a>
                            </div>
                            
                            {{-- Hidden Delete Form --}}
                            <form id="delete-form-{{ $course->id }}" 
                                  action="{{ route('superadmin.courses.destroy', $course) }}" 
                                  method="POST" 
                                  style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>No courses found for review</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($courses instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }}
                    of {{ $courses->total() }} courses
                </div>
                <div>
                    {{ $courses->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>
</div>

{{-- SweetAlert2 for better confirm dialogs --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(courseId, courseTitle) {
    Swal.fire({
        title: 'Delete Course Permanently?',
        html: `Are you sure you want to <strong>permanently delete</strong> this course:<br><strong>"${courseTitle}"</strong>?<br><br>` +
              `<span style="color: #be123c; font-weight: 600;">⚠️ This action cannot be undone!</span><br>` +
              `<span style="color: #9ca3af;"><small>All related data (sections, lessons, enrollments) will also be deleted.</small></span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#be123c',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash-fill"></i> Yes, Delete Permanently!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + courseId).submit();
        }
    });
}
</script>

@endsection
