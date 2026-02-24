@extends('layouts.volt')

@section('title', 'Student Dashboard')

@section('content')

{{-- ===========================
     CUSTOM STYLE THEME
=========================== --}}
<style>
    /* MENGGUNAKAN GLOBAL VARIABLES DARI VOLT.BLADE.PHP */
    :root {
        /* LIGHT MODE MAPPING */
        --cx-bg: var(--bg-body);       /* Slate 50 */
        --cx-card: var(--white);       /* White */
        --cx-border: var(--border-color); /* Slate 200 */
        --cx-muted: var(--text-muted); /* Slate 600 */
        --cx-text: var(--text-main);   /* Slate 900 */
        
        /* Updated to match Student Purple Theme */
        --cx-primary: #6f42c1;
        --cx-primary-soft: rgba(111, 66, 193, 0.1);
        --cx-accent: #6f42c1; /* Match primary for consistency */
    }

    .cx-dashboard-wrapper {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--cx-text);
    }

    /* HEADER */
    .cx-title {
        font-size: 2rem;
        font-weight: 800;
        color: var(--slate-900); /* Dark text */
        letter-spacing: -0.025em;
    }
    .cx-subtitle {
        font-size: 1rem;
        color: var(--slate-600);
        font-weight: 500;
    }

    /* COURSE GRID CARD */
    .cx-course-card {
        background: var(--cx-card);
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid var(--cx-border);
        transition: all .3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .cx-course-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.03);
    }

    .cx-thumb {
        height: 140px;
        /* Gradient yang lebih soft untuk light mode */
        background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
        position: relative;
        overflow: hidden;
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
        color: var(--cx-text);
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .cx-title-sm {
        font-size: 1rem;
        font-weight: 700;
        color: var(--slate-900);
        line-height: 1.4;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .cx-meta {
        font-size: .85rem;
        color: var(--slate-600);
        font-weight: 500;
    }

    .cx-label {
        padding: .25rem .75rem;
        border-radius: 9999px;
        font-size: .75rem;
        display: inline-block;
        font-weight: 600;
        letter-spacing: 0.025em;
    }

    .cx-enrolled {
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: #6366f1; /* Darker Indigo */
    }

    .cx-new {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: #059669; /* Darker Emerald */
    }

    .cx-link {
        font-size: .875rem;
        color: var(--cx-primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }
    .cx-link:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }
    
    /* Section Headers */
    .section-header {
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--cx-border);
        padding-bottom: 1rem;
    }

    /* === HARGA COURSE === */
    .cx-price {
        font-size: 1rem;
        font-weight: 700;
        color: var(--slate-800);
    }
    
    /* Section Titles (My Courses / Marketplace) */
    h6.text-light {
        color: var(--slate-900) !important; /* Force to dark */
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }

    /* ==== BODY HORIZONTAL ==== */
    .cx-body-horizontal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem;
        gap: 1rem;
    }

    .cx-body-left {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .cx-body-right {
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }
    
    .text-muted {
        color: var(--slate-500) !important;
    }
</style>

{{-- ===========================
     DASHBOARD CONTENT
=========================== --}}
<div class="cx-dashboard-wrapper">
    <div class="cx-panel">

        {{-- Header --}}
        <div class="mb-4">
            <h3 class="cx-title mb-1">Dashboard</h3>
            <p class="cx-subtitle">
                Selamat datang kembali, {{ strtoupper(Auth::user()->name) }} — lanjutkan pembelajaranmu!
            </p>
        </div>

        {{-- ===========================
             STATS ROW
        =========================== --}}
        <div class="row g-3 mb-5">
            {{-- Stat 1: Total Courses --}}
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-4 bg-white border h-100 d-flex align-items-center gap-3 shadow-sm">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                        <i class="bi bi-journal-bookmark-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Total Courses</div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Stat 2: Active --}}
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-4 bg-white border h-100 d-flex align-items-center gap-3 shadow-sm">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Sedang Dipelajari</div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['active'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Stat 3: Completed --}}
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-4 bg-white border h-100 d-flex align-items-center gap-3 shadow-sm">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Selesai / Sertifikat</div>
                        <div class="fs-4 fw-bold text-dark">{{ $stats['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===========================
            MY COURSES SECTION
        ============================ --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h6 class="text-light fw-bold">My Courses</h6>
                <p class="cx-subtitle m-0">Course yang sedang kamu ikuti.</p>
            </div>
            <a href="{{ route('enroll.index') }}" class="cx-link">Lihat Semua →</a>
        </div>

        <div class="row g-3 mb-4">
            @forelse($myCourses as $c)
            <div class="col-6 col-md-4">
                <div class="cx-course-card h-100">
                    <div class="cx-thumb">
                        @if($c->thumbnail)
                            <img src="{{ asset('storage/' . $c->thumbnail) }}" 
                                 class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center bg-light text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                    </div>

                    <div class="cx-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="cx-title-sm">{{ $c->title ?? 'Course Title' }}</span>
                            <span class="cx-label cx-enrolled">ENROLLED</span>
                        </div>

                        <a href="{{ route('courses.learn', $c->id) }}" class="cx-link">
                            <i class="bi bi-play-circle-fill me-1"></i> Lanjut Belajar
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-muted">Belum ada course yang kamu ikuti.</div>
            </div>
            @endforelse
        </div>

        {{-- ===========================
            MARKETPLACE SECTION
        ============================ --}}
        <div class="d-flex justify-content-between align-items-center mb-2 mt-4">
            <div>
                <h6 class="text-light fw-bold">Marketplace</h6>
                <p class="cx-subtitle m-0">Rekomendasi course untuk kamu.</p>
            </div>
            <a href="{{ route('marketplace') }}" class="cx-link">Telusuri Semua →</a>
        </div>

        <div class="row g-3">
            @forelse($market as $m)
            <div class="col-6 col-md-3">
                <div class="cx-course-card h-100">

                    {{-- THUMBNAIL TETAP DI ATAS --}}
                    <div class="cx-thumb">
                        @if($m->thumbnail)
                            <img src="{{ asset('storage/' . $m->thumbnail) }}" 
                                 class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="w-100 h-100 d-flex justify-content-center align-items-center bg-light text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                    </div>

                    {{-- DETAIL DALAM LAYOUT HORIZONTAL (KIRI–KANAN) --}}
                    <div class="cx-body-horizontal">

                        {{-- KIRI: JUDUL + HARGA --}}
                        <div class="cx-body-left">
                            <span class="cx-title-sm">{{ $m->title }}</span>

                            <span class="cx-price">
                                @if(isset($m->price) && $m->price > 0)
                                    Rp {{ number_format($m->price, 0, ',', '.') }}
                                @else
                                    Gratis
                                @endif
                            </span>
                        </div>

                        {{-- KANAN: BADGE NEW + LINK --}}
                        <div class="cx-body-right">
                            <span class="cx-label cx-new">NEW</span>
                            <br>
                            <a href="{{ route('courses.show', $m->id) }}" class="cx-link">Detail Course →</a>
                        </div>

                    </div>

                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-muted">Marketplace masih kosong.</div>
            </div>
            @endforelse
        </div>

    </div>
</div>

@endsection
