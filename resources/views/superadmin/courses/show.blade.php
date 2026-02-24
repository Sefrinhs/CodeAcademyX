@extends('layouts.volt')

@section('title', 'Superadmin • Course Detail')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .course-detail-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2rem 1rem;
    }

    .course-detail-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .course-header-card {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .course-header-card::before {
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

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 0.5rem 1rem;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        margin-bottom: 1.5rem;
    }

    .back-button:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateX(-4px);
    }

    .course-title-section {
        display: flex;
        gap: 2rem;
        align-items: start;
    }

    .course-thumbnail-large {
        width: 250px;
        height: 140px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .course-thumbnail-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .course-thumbnail-large .placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.5);
    }

    .course-info-main {
        flex: 1;
    }

    .course-title-main {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .course-instructor-info {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 1rem;
    }

    .course-meta-badges {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .status-badge-large {
        padding: 0.625rem 1.25rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .status-badge-large.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge-large.approved,
    .status-badge-large.published {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge-large.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge-large.draft {
        background: #e2e8f0;
        color: #475569;
    }

    /* Statistics Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .stat-icon.teal {
        background: #2563eb;
        color: white;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1e293b;
    }

    /* Tabs */
    .tabs-nav {
        background: white;
        border-radius: 16px;
        padding: 0.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .tab-button {
        flex: 1;
        min-width: 120px;
        padding: 0.875rem 1.5rem;
        border-radius: 12px;
        border: none;
        background: transparent;
        color: #64748b;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .tab-button:hover {
        background: #f8fafc;
        color: #14b8a6;
    }

    .tab-button.active {
        background: #2563eb;
        color: white;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Content Section */
    .content-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .section-accordion {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .section-header {
        background: #f8fafc;
        padding: 1.25rem 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .section-header:hover {
        background: #f1f5f9;
    }

    .section-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
        margin: 0;
    }

    .section-lessons-count {
        color: #64748b;
        font-size: 0.9rem;
        margin-left: 1rem;
    }

    .section-toggle {
        color: #14b8a6;
        font-size: 1.25rem;
        transition: transform 0.3s ease;
    }

    .section-header.collapsed .section-toggle {
        transform: rotate(-90deg);
    }

    .section-body {
        padding: 1rem 1.5rem;
        background: white;
    }

    .lesson-item {
        padding: 0.875rem 1rem;
        border-left: 3px solid #e2e8f0;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .lesson-item:hover {
        border-left-color: #2563eb;
        background: #f8fafc;
    }

    .lesson-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lesson-icon.video {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .lesson-icon.text {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
    }

    .lesson-icon.file {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .lesson-info {
        flex: 1;
    }

    .lesson-title-text {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .lesson-type-badge {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 600;
    }

    /* Table Styles */
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .data-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-align: left;
        padding: 1rem 1.25rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table tbody td {
        padding: 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    .progress-container {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .progress-bar-wrapper {
        flex: 1;
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: #2563eb;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .progress-text {
        font-weight: 700;
        color: #2563eb;
        min-width: 50px;
        text-align: right;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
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

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 0.875rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        color: white;
    }

    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        color: white;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .course-title-section {
            flex-direction: column;
        }

        .course-thumbnail-large {
            width: 100%;
            height: 200px;
        }

        .stats-row {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }

        .data-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="course-detail-container">
    <div class="course-detail-wrapper">

        {{-- Header Card --}}
        <div class="course-header-card">
            <div class="header-content">
                <a href="{{ route('superadmin.courses.index') }}" class="back-button">
                    <i class="bi bi-arrow-left"></i>
                    Back to Courses
                </a>

                <div class="course-title-section">
                    {{-- Thumbnail --}}
                    <div class="course-thumbnail-large">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/'.$course->thumbnail) }}" alt="{{ $course->title }}">
                        @else
                            <div class="placeholder">
                                <i class="bi bi-image" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Course Info --}}
                    <div class="course-info-main">
                        <h1 class="course-title-main">{{ $course->title }}</h1>
                        
                        <div class="course-instructor-info">
                            <i class="bi bi-person-circle"></i>
                            by <strong>{{ $course->instructor->name ?? 'Unknown' }}</strong>
                        </div>

                        <div class="course-meta-badges">
                            <span class="meta-badge">
                                <i class="bi bi-tag"></i>
                                {{ $course->category ?? 'Uncategorized' }}
                            </span>
                            <span class="meta-badge">
                                <i class="bi bi-signal"></i>
                                {{ $course->level ?? 'All Levels' }}
                            </span>
                            <span class="meta-badge">
                                <i class="bi bi-cash-coin"></i>
                                @if((float)($course->price ?? 0) == 0)
                                    Free
                                @else
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                @endif
                            </span>
                            <span class="status-badge-large {{ $course->status }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon teal">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-label">Total Students</div>
                <div class="stat-value">{{ $stats['total_students'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-collection-fill"></i>
                </div>
                <div class="stat-label">Sections</div>
                <div class="stat-value">{{ $stats['total_sections'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-play-circle-fill"></i>
                </div>
                <div class="stat-label">Lessons</div>
                <div class="stat-value">{{ $stats['total_lessons'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-clipboard-check-fill"></i>
                </div>
                <div class="stat-label">Quizzes</div>
                <div class="stat-value">{{ $stats['total_quizzes'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div class="stat-label">Average Rating</div>
                <div class="stat-value">
                    {{ $stats['avg_rating'] }}
                    <span style="font-size: 0.9rem; color: #64748b;">({{ $stats['rating_count'] }})</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon teal">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="stat-label">Avg. Completion</div>
                <div class="stat-value">{{ $stats['avg_completion_rate'] }}%</div>
            </div>
        </div>

        {{-- Tabs Navigation --}}
        <div class="tabs-nav">
            <button class="tab-button active" onclick="switchTab('overview')">
                <i class="bi bi-info-circle-fill"></i>
                Overview
            </button>
            <button class="tab-button" onclick="switchTab('content')">
                <i class="bi bi-collection-fill"></i>
                Course Content
            </button>
            <button class="tab-button" onclick="switchTab('quizzes')">
                <i class="bi bi-clipboard-check-fill"></i>
                Quizzes ({{ $stats['total_quizzes'] }})
            </button>
            <button class="tab-button" onclick="switchTab('students')">
                <i class="bi bi-people-fill"></i>
                Students ({{ $stats['total_students'] }})
            </button>
        </div>

        {{-- Tab Content: Overview --}}
        <div id="tab-overview" class="tab-content active">
            <div class="content-card">
                <h3 style="margin-bottom: 1.5rem; color: #1e293b; font-weight: 700;">
                    <i class="bi bi-info-circle-fill" style="color: #14b8a6;"></i>
                    Course Overview
                </h3>

                @if($course->subtitle)
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="color: #64748b; font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Subtitle</h4>
                        <p style="color: #1e293b; margin: 0;">{{ $course->subtitle }}</p>
                    </div>
                @endif

                @if($course->short_description)
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="color: #64748b; font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Short Description</h4>
                        <p style="color: #1e293b; margin: 0;">{{ $course->short_description }}</p>
                    </div>
                @endif

                @if($course->full_description)
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="color: #64748b; font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Full Description</h4>
                        <div style="color: #1e293b; line-height: 1.6;">
                            {!! nl2br(e($course->full_description)) !!}
                        </div>
                    </div>
                @endif

                @if(!$course->subtitle && !$course->short_description && !$course->full_description)
                    <div class="empty-state">
                        <i class="bi bi-text-paragraph"></i>
                        <p>No detailed description available</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Tab Content: Course Content --}}
        <div id="tab-content" class="tab-content">
            <div class="content-card">
                <h3 style="margin-bottom: 1.5rem; color: #1e293b; font-weight: 700;">
                    <i class="bi bi-collection-fill" style="color: #14b8a6;"></i>
                    Course Content Structure
                </h3>

                @forelse($course->sections as $section)
                    <div class="section-accordion">
                        <div class="section-header collapsed" onclick="toggleSection(this)">
                            <div>
                                <span class="section-title">{{ $section->title }}</span>
                                <span class="section-lessons-count">
                                    ({{ $section->lessons->count() }} {{ Str::plural('lesson', $section->lessons->count()) }})
                                </span>
                            </div>
                            <i class="bi bi-chevron-down section-toggle"></i>
                        </div>
                        <div class="section-body" style="display: none;">
                            @forelse($section->lessons as $lesson)
                                <div class="lesson-item">
                                    <div class="lesson-icon {{ $lesson->type }}">
                                        @if($lesson->type === 'video')
                                            <i class="bi bi-play-circle-fill"></i>
                                        @elseif($lesson->type === 'text')
                                            <i class="bi bi-file-text-fill"></i>
                                        @elseif($lesson->type === 'file')
                                            <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                        @else
                                            <i class="bi bi-link-45deg"></i>
                                        @endif
                                    </div>
                                    <div class="lesson-info">
                                        <div class="lesson-title-text">{{ $lesson->title }}</div>
                                        <div class="lesson-type-badge">{{ $lesson->type }}</div>
                                    </div>
                                </div>
                            @empty
                                <div style="padding: 1rem; text-align: center; color: #94a3b8;">
                                    <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                                    No lessons in this section
                                </div>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-collection"></i>
                        <p>No sections created yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tab Content: Quizzes --}}
        <div id="tab-quizzes" class="tab-content">
            <div class="content-card">
                <h3 style="margin-bottom: 1.5rem; color: #1e293b; font-weight: 700;">
                    <i class="bi bi-clipboard-check-fill" style="color: #14b8a6;"></i>
                    Course Quizzes
                </h3>

                @if($quizzes->count() > 0)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Quiz Title</th>
                                <th>Section</th>
                                <th>Passing Score</th>
                                <th>Questions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quizzes as $quiz)
                                <tr>
                                    <td style="font-weight: 600; color: #1e293b;">
                                        {{ $quiz->title }}
                                    </td>
                                    <td style="color: #64748b;">
                                        {{ $quiz->section->title ?? '-' }}
                                    </td>
                                    <td>
                                        <span style="background: #fef3c7; color: #92400e; padding: 0.375rem 0.75rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                            {{ $quiz->passing_score ?? 70 }}%
                                        </span>
                                    </td>
                                    <td style="color: #64748b;">
                                        {{ $quiz->questions->count() ?? 0 }} questions
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="bi bi-clipboard-x"></i>
                        <p>No quizzes available for this course</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Tab Content: Students --}}
        <div id="tab-students" class="tab-content">
            <div class="content-card">
                <h3 style="margin-bottom: 1.5rem; color: #1e293b; font-weight: 700;">
                    <i class="bi bi-people-fill" style="color: #14b8a6;"></i>
                    Enrolled Students & Progress
                </h3>

                @if($studentsWithProgress->count() > 0)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Enrolled Date</th>
                                <th>Progress</th>
                                <th>Completion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentsWithProgress as $studentData)
                                <tr>
                                    <td style="font-weight: 600; color: #1e293b;">
                                        {{ $studentData['user']->name }}
                                    </td>
                                    <td style="color: #64748b;">
                                        {{ $studentData['user']->email }}
                                    </td>
                                    <td style="color: #64748b;">
                                        {{ $studentData['enrolled_at']->format('d M Y') }}
                                    </td>
                                    <td>
                                        <div class="progress-container">
                                            <div class="progress-bar-wrapper">
                                                <div class="progress-bar-fill" style="width: {{ $studentData['completion_percentage'] }}%"></div>
                                            </div>
                                            <div class="progress-text">{{ $studentData['completion_percentage'] }}%</div>
                                        </div>
                                    </td>
                                    <td style="color: #64748b;">
                                        {{ $studentData['completed_lessons'] }} / {{ $studentData['total_lessons'] }} lessons
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>No students enrolled yet</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="action-buttons">
            <a href="{{ route('superadmin.courses.edit', $course) }}" class="btn-action btn-primary">
                <i class="bi bi-pencil-square"></i>
                Edit Course
            </a>

            <button type="button" onclick="confirmDelete()" class="btn-action btn-danger">
                <i class="bi bi-trash"></i>
                Delete Course
            </button>
        </div>

        {{-- Hidden Delete Form --}}
        <form id="delete-form" action="{{ route('superadmin.courses.destroy', $course) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Tab Switching
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Remove active from all buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById('tab-' + tabName).classList.add('active');
    
    // Set active button
    event.target.closest('.tab-button').classList.add('active');
}

// Section Accordion Toggle
function toggleSection(header) {
    const body = header.nextElementSibling;
    const isCollapsed = header.classList.contains('collapsed');
    
    if (isCollapsed) {
        header.classList.remove('collapsed');
        body.style.display = 'block';
    } else {
        header.classList.add('collapsed');
        body.style.display = 'none';
    }
}

// Delete Confirmation
function confirmDelete() {
    Swal.fire({
        title: 'Delete Course Permanently?',
        html: 'Are you sure you want to <strong>permanently delete</strong> this course:<br>' +
              '<strong>"{{ addslashes($course->title) }}"</strong>?<br><br>' +
              '<span style="color: #ef4444; font-weight: 600;">⚠️ This action cannot be undone!</span><br>' +
              '<span style="color: #9ca3af;"><small>All related data (sections, lessons, enrollments) will also be deleted.</small></span>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash-fill"></i> Yes, Delete Permanently!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
}
</script>

@endsection
