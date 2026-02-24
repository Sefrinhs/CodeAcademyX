@extends('layouts.volt')

@section('title', 'My Courses')

@section('content')

{{-- ===========================
     CUSTOM STYLE (MATCH LOGIN & DASHBOARD)
=========================== --}}
<style>
    :root {
        --cx-bg: var(--bg-body);
        --cx-card: var(--white);
        --cx-border: var(--border-color);
        --cx-muted: var(--text-muted);
        --cx-text: var(--text-main);
        
        /* Updated to match Student Purple Theme */
        --cx-primary: #6f42c1;
        --cx-accent: #6f42c1;
    }

    .cx-wrapper {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
    }

    .cx-panel {
        background: transparent;
        border: none;
        box-shadow: none;
        padding: 0;
        color: var(--cx-text);
    }

    .cx-title-page {
        font-size: 2rem;
        font-weight: 800;
        color: var(--slate-900);
        letter-spacing: -0.025em;
    }
    .cx-subtitle {
        font-size: 1rem;
        color: var(--slate-600);
        font-weight: 400;
    }

    /* CARD COURSE */
    .cx-course-card {
        background: var(--cx-card);
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid var(--cx-border);
        transition: all .3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .cx-course-card:hover {
        transform: translateY(-5px);
        border-color: var(--cx-primary);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
    }

    .cx-thumb {
        height: 140px;
        background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
        position: relative;
    }
    
    .cx-thumb::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 1px 1px, rgba(99,102,241,0.15) 1px, transparent 0);
        background-size: 20px 20px;
        opacity: 0.6;
    }

    .cx-body {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .cx-title-sm {
        font-size: 1rem;
        font-weight: 700;
        color: var(--slate-900);
        margin-bottom: 0.25rem;
    }

    .cx-meta {
        font-size: .85rem;
        color: var(--slate-600);
    }

    .cx-label {
        padding: .25rem .75rem;
        border-radius: 9999px;
        font-size: .75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        letter-spacing: 0.025em;
    }

    .cx-enrolled {
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: #6366f1;
    }

    .cx-progress-bar {
        height: 6px;
        border-radius: 999px;
        background: #f1f5f9; /* Slate 100 */
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .cx-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--cx-primary), var(--cx-accent));
        border-radius: 999px;
    }

    .cx-link {
        font-size: .875rem;
        color: var(--cx-primary);
        text-decoration: none;
        font-weight: 600;
        margin-top: auto; /* Push to bottom */
        display: inline-block;
    }
    .cx-link:hover {
        color: var(--cx-accent);
    }
</style>

{{-- ===========================
        CONTENT
=========================== --}}
<div class="cx-wrapper">
    <div class="cx-panel">

        {{-- Header --}}
        <div class="mb-4">
            <h3 class="cx-title-page mb-1">My Courses</h3>
            <p class="cx-subtitle mb-0">
                Semua course yang sudah kamu ikuti di CodeAkademyX.
            </p>
        </div>

        {{-- LIST COURSE --}}
        <div class="row g-3">
            @forelse($myCourses as $course)
                @php
                    // kalau controller kirim progres, pakai itu
                    $progress = $course->progress_percentage ?? 0;
                @endphp

                <div class="col-12 col-md-4">
                    <div class="cx-course-card h-100">
                        <div class="cx-thumb">
                            @if($course->thumbnail)
                                <img src="{{ asset('storage/' . $course->thumbnail) }}" 
                                     class="w-100 h-100 object-fit-cover" 
                                     style="object-fit: cover;">
                            @else
                                <div class="w-100 h-100 d-flex justify-content-center align-items-center bg-light text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            @endif
                        </div>

                        <div class="cx-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div>
                                    <div class="cx-title-sm">
                                        {{ $course->title ?? 'Course Title' }}
                                    </div>
                                    <div class="cx-meta">
                                        {{ $course->category ?? 'General' }} ·
                                        {{ $course->level ?? 'Beginner' }}
                                    </div>
                                </div>

                                <span class="cx-label cx-enrolled">
                                    ● ENROLLED
                                </span>
                            </div>

                            {{-- Progress bar kalau ada --}}
                            <div class="mt-2 mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="cx-meta">Progress</span>
                                    <span class="cx-meta">{{ $progress }}%</span>
                                </div>
                                <div class="cx-progress-bar">
                                    <div class="cx-progress-fill" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <a href="{{ route('courses.show', $course->id) }}"
                                   class="cx-link">
                                    Lanjutkan belajar →
                                </a>
                                @if(!empty($course->pivot?->created_at))
                                    <span class="cx-meta">
                                        Enrolled: {{ $course->pivot->created_at->format('d M Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-muted">
                        Kamu belum mengikuti course apa pun.  
                        <a href="{{ route('marketplace') }}" class="cx-link">Cari course di marketplace →</a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</div>

@endsection
