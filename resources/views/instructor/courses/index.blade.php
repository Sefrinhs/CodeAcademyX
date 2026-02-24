@extends('layouts.instructor')

@section('title','Course Saya')

@section('content')

<style>
    /* ===== MODERN COURSE LIST - MATCHING PROFILE THEME ===== */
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
        background: var(--blue-primary);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 51, 102, 0.4);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .courses-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .courses-header p {
        opacity: 0.95;
        font-size: 1rem;
        margin-bottom: 0;
    }

    .btn-create {
        background: white;
        color: var(--blue-primary);
        padding: 0.875rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        color: var(--blue-primary);
    }

    .btn-create i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }

    /* Course Grid */
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    /* Course Card */
    .course-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Stagger animation for course cards */
    .course-card:nth-child(1) { animation-delay: 0.1s; }
    .course-card:nth-child(2) { animation-delay: 0.2s; }
    .course-card:nth-child(3) { animation-delay: 0.3s; }
    .course-card:nth-child(4) { animation-delay: 0.4s; }
    .course-card:nth-child(5) { animation-delay: 0.5s; }
    .course-card:nth-child(6) { animation-delay: 0.6s; }

    .course-card:hover {
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        transform: translateY(-8px) scale(1.02);
    }

    .course-card-header {
        padding: 1.5rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .course-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .meta-item {
        display: inline-flex;
        align-items: center;
        font-size: 0.85rem;
        color: #64748b;
        background: #f8fafc;
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
    }

    .meta-item i {
        margin-right: 0.4rem;
        color: var(--blue-primary);
    }

    .course-card-body {
        padding: 1.5rem;
        flex: 1;
    }

    .course-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-box {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--blue-primary);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .course-badges {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .badge {
        padding: 0.4rem 0.875rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }

    .badge i {
        margin-right: 0.4rem;
    }

    .badge-published {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-draft {
        background: #e2e8f0;
        color: #475569;
    }

    .badge-free {
        background: #dbeafe;
        color: var(--blue-primary);
    }

    .badge-paid {
        background: #fef3c7;
        color: #92400e;
    }

    .course-card-footer {
        padding: 1.5rem;
        background: #f8fafc;
        border-top: 2px solid #e2e8f0;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        flex: 1;
        padding: 0.75rem 1rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn i {
        margin-right: 0.4rem;
    }

    .btn-primary {
        background: var(--blue-primary);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-outline {
        background: white;
        color: var(--blue-primary);
        border: 2px solid #e2e8f0;
    }

    .btn-outline:hover {
        border-color: var(--blue-primary);
        background: #f8fafc;
        color: var(--blue-primary);
    }

    /* Empty State */
    .empty-state {
        background: white;
        border-radius: 16px;
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: var(--blue-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        font-size: 3rem;
        color: white;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #64748b;
        margin-bottom: 2rem;
        font-size: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .courses-container {
            padding: 1.5rem 0.75rem;
        }

        .courses-header {
            flex-direction: column;
            text-align: center;
            padding: 2rem 1.5rem;
        }

        .courses-header h1 {
            font-size: 1.5rem;
        }

        .btn-create {
            margin-top: 1rem;
        }

        .courses-grid {
            grid-template-columns: 1fr;
        }

        .course-stats {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="courses-container">
    <div class="courses-wrapper">

        {{-- Header --}}
        <div class="courses-header">
            <div>
                <h1>📚 Course Saya</h1>
                <p>Kelola semua course yang Anda buat sebagai instructor</p>
            </div>
            <a href="{{ route('instructor.courses.create') }}" class="btn-create">
                <i class="bi bi-plus-circle-fill"></i>
                Buat Course Baru
            </a>
        </div>

        {{-- Course Grid --}}
        @if($courses->count() > 0)
            <div class="courses-grid">
                @foreach($courses as $course)
                    <div class="course-card">
                        {{-- Card Header --}}
                        <div class="course-card-header">
                            <div class="mb-3 rounded overflow-hidden" style="height: 180px; background: #f1f5f9;">
                                @if($course->thumbnail)
                                    <img src="{{ asset('storage/' . $course->thumbnail) }}" 
                                         class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="d-flex w-100 h-100 justify-content-center align-items-center text-muted">
                                        <i class="bi bi-image fs-1 opacity-50"></i>
                                    </div>
                                @endif
                            </div>

                            <h3 class="course-title">{{ $course->title }}</h3>
                            
                            <div class="course-meta">
                                @if($course->category)
                                    <span class="meta-item">
                                        <i class="bi bi-folder-fill"></i>
                                        {{ $course->category }}
                                    </span>
                                @endif
                                
                                @if($course->level)
                                    <span class="meta-item">
                                        <i class="bi bi-bar-chart-fill"></i>
                                        {{ $course->level }}
                                    </span>
                                @endif
                            </div>

                            <div class="course-badges">
                                {{-- Status Badge --}}
                                @if($course->status === 'published')
                                    <span class="badge badge-published">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Published
                                    </span>
                                @elseif($course->status === 'pending')
                                    <span class="badge badge-pending" style="background: #fef3c7; color: #92400e;">
                                        <i class="bi bi-hourglass-split"></i>
                                        Pending Review
                                    </span>
                                @elseif($course->status === 'rejected')
                                    <span class="badge badge-rejected" style="background: #fee2e2; color: #991b1b;">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Rejected
                                    </span>
                                @else
                                    <span class="badge badge-draft">
                                        <i class="bi bi-file-earmark-fill"></i>
                                        Draft
                                    </span>
                                @endif

                                {{-- Price Badge --}}
                                @php $price = $course->price ?? 0; @endphp
                                @if($price == 0)
                                    <span class="badge badge-free">
                                        <i class="bi bi-gift-fill"></i>
                                        Gratis
                                    </span>
                                @else
                                    <span class="badge badge-paid">
                                        <i class="bi bi-currency-dollar"></i>
                                        Rp {{ number_format($price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="course-card-body">
                            <div class="course-stats">
                                <div class="stat-box">
                                    <div class="stat-value">{{ $course->enrollments_count ?? 0 }}</div>
                                    <div class="stat-label">Siswa</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value">{{ $course->sections_count ?? 0 }}</div>
                                    <div class="stat-label">Sections</div>
                                </div>
                            </div>
                        </div>

                        {{-- Card Footer --}}
                        <div class="course-card-footer">
                            <div class="action-buttons">
                                <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                    Edit
                                </a>
                                <a href="{{ route('instructor.courses.contents', $course) }}" class="btn btn-outline">
                                    <i class="bi bi-collection-fill"></i>
                                    Konten
                                </a>
                                @if(Route::has('instructor.courses.students'))
                                    <a href="{{ route('instructor.courses.students', $course) }}" class="btn btn-outline">
                                        <i class="bi bi-people-fill"></i>
                                        Siswa
                                    </a>
                                @endif
                                
                                {{-- DELETE BUTTON --}}
                                <button type="button" 
                                        class="btn btn-danger" 
                                        onclick="confirmDelete({{ $course->id }}, '{{ $course->title }}')"
                                        style="background: #ef4444; color: white; border: none;">
                                    <i class="bi bi-trash-fill"></i>
                                    Hapus
                                </button>
                            </div>
                            
                            {{-- Hidden Delete Form --}}
                            <form id="delete-form-{{ $course->id }}" 
                                  action="{{ route('instructor.courses.destroy', $course) }}" 
                                  method="POST" 
                                  style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h3>Belum Ada Course</h3>
                <p>Mulai berbagi pengetahuan Anda dengan membuat course pertama!</p>
                <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary" style="display: inline-flex;">
                    <i class="bi bi-plus-circle-fill"></i>
                    Buat Course Pertama
                </a>
            </div>
        @endif

    </div>
</div>

{{-- SweetAlert2 for better confirm dialogs --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(courseId, courseTitle) {
    Swal.fire({
        title: 'Hapus Course?',
        html: `Apakah Anda yakin ingin menghapus course:<br><strong>"${courseTitle}"</strong>?<br><br>` +
              `<span style="color: #ef4444; font-weight: 600;">⚠️ Tindakan ini tidak dapat dibatalkan!</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash-fill"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the delete form
            document.getElementById('delete-form-' + courseId).submit();
        }
    });
}
</script>

@endsection
