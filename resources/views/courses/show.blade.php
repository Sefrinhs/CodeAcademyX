@extends('layouts.volt')

@section('title', $course->title)

@section('content')
<style>
    /* KONFIGURASI TEMA HALAMAN INI */
    :root {
        --cx-primary: #6f42c1;
        --cx-primary-dark: #5a32a3;
        --cx-bg-soft: #f8fafc;
        --cx-card-bg: #ffffff;
        --cx-text-main: #1e293b;
        --cx-text-muted: #64748b;
        --cx-border: #e2e8f0;
    }

    .cx-detail-wrapper {
        margin: -1.5rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: var(--bg-body); /* Mengikuti layout utama */
        color: var(--cx-text-main);
    }

    /* HEADER SECTION */
    .cx-header-section {
        margin-bottom: 2rem;
    }

    .cx-breadcrumb {
        font-size: 0.9rem;
        color: var(--cx-text-muted);
        margin-bottom: 0.5rem;
    }

    .cx-detail-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--cx-text-main);
        letter-spacing: -0.025em;
        line-height: 1.2;
    }

    .cx-badge-category {
        background: rgba(111, 66, 193, 0.1);
        color: var(--cx-primary);
        font-weight: 600;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-size: 0.85rem;
        display: inline-block;
        margin-top: 0.5rem;
    }

    /* GRID LAYOUT */
    .cx-main-content {
        background: var(--cx-card-bg);
        border: 1px solid var(--cx-border);
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    /* COVER IMAGE */
    .cx-course-cover {
        border-radius: 1rem;
        overflow: hidden;
        margin-bottom: 2rem;
        aspect-ratio: 16/9;
        background: #f1f5f9;
        position: relative;
    }
    
    .cx-course-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* SIDEBAR (PRICING CARD) */
    .cx-price-card {
        background: #fff;
        border: 1px solid var(--cx-border);
        border-radius: 1.25rem;
        padding: 1.5rem;
        position: sticky;
        top: 2rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .cx-price-amount {
        font-size: 2rem;
        font-weight: 800;
        color: var(--cx-text-main);
        margin-bottom: 0.25rem;
    }

    .cx-price-label {
        color: var(--cx-text-muted);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .btn-buy {
        background: var(--cx-primary);
        color: #fff;
        width: 100%;
        padding: 0.85rem;
        border-radius: 0.75rem;
        font-weight: 600;
        border: none;
        transition: all 0.2s;
    }
    .btn-buy:hover {
        background: var(--cx-primary-dark);
        transform: translateY(-2px);
    }

    .btn-start {
        background: #10b981; /* Emerald */
        color: #fff;
        width: 100%;
        padding: 0.85rem;
        border-radius: 0.75rem;
        font-weight: 600;
        border: none;
        transition: all 0.2s;
    }
    .btn-start:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    /* TABS / SECTIONS */
    .cx-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--cx-text-main);
        border-left: 4px solid var(--cx-primary);
        padding-left: 1rem;
    }

    .cx-desc-text {
        color: var(--slate-600);
        line-height: 1.7;
        font-size: 1rem;
    }

    .smallest {
        font-size: 0.75rem;
    }

    .cx-review-item:last-child {
        border-bottom: none !important;
    }

    @media(max-width: 768px) {
        .cx-detail-wrapper {
            margin: -1rem;
            padding: 1.5rem;
        }
        .cx-detail-title {
            font-size: 1.75rem;
        }
    }
</style>

<div class="cx-detail-wrapper">
    <div class="container-fluid p-0" style="max-width: 1200px; margin: 0 auto;">
        
        @if(session('error'))
            <div class="alert alert-danger mb-4 rounded-3 border-0 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="row g-4">
            {{-- KOLOM KIRI: KONTEN UTAMA --}}
            <div class="col-12 col-lg-8">
                
                {{-- HEADER --}}
                <div class="cx-header-section">
                    <div class="cx-breadcrumb">
                        Courses &rsaquo; {{ $course->category ?? 'General' }} &rsaquo; Detail
                    </div>
                    <h1 class="cx-detail-title mb-2">{{ $course->title }}</h1>
                    
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <span class="cx-badge-category">{{ $course->level ?? 'Semua Level' }}</span>
                        
                        {{-- Rating Header --}}
                        <div class="d-flex align-items-center gap-1 text-warning">
                            @php $avg = $course->avgRating(); @endphp
                            @for($i=1; $i<=5; $i++)
                                <i class="bi {{ $i <= $avg ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                            <span class="ms-1 fw-bold text-dark">{{ $avg }}</span>
                            <a href="#ulasan" class="text-muted small text-decoration-none">({{ $course->ratingCount() }} ulasan)</a>
                        </div>

                        @if($course->instructor)
                            <span class="text-muted small">
                                by <strong>{{ $course->instructor->name }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                {{-- MAIN CARD --}}
                <div class="cx-main-content">
                    {{-- Cover Image --}}
                    <div class="cx-course-cover">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}">
                        @else
                            <div class="d-flex w-100 h-100 justify-content-center align-items-center bg-light text-muted">
                                <i class="bi bi-image fs-1 opacity-25"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-5">
                        <h3 class="cx-section-title">Tentang Course Ini</h3>
                        <div class="cx-desc-text">
                            @if($course->description)
                                {!! nl2br(e($course->description)) !!}
                            @else
                                <p class="text-muted fst-italic">Belum ada deskripsi untuk course ini.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Ulasan / Feedback --}}
                    <div id="ulasan">
                        <h3 class="cx-section-title">Ulasan Alumni</h3>
                        <div class="cx-reviews-list">
                            @forelse($course->ratings()->with('user')->latest()->take(10)->get() as $rat)
                                <div class="cx-review-item p-3 mb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width: 32px; height: 32px;">
                                                @if($rat->user->photo)
                                                    <img src="{{ asset('storage/' . $rat->user->photo) }}" class="rounded-circle w-100 h-100 object-fit-cover">
                                                @else
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($rat->user->name) }}&background=6f42c1&color=fff" class="rounded-circle w-100 h-100">
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-bold small">{{ $rat->user->name }}</div>
                                                <div class="cx-rating-stars small text-warning">
                                                    @for($i=1; $i<=5; $i++)
                                                        <i class="bi {{ $i <= $rat->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-muted smallest">{{ $rat->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if($rat->review)
                                        <p class="mb-0 small text-secondary fst-italic">"{{ $rat->review }}"</p>
                                    @endif
                                </div>
                            @empty
                                <div class="alert alert-light border text-center py-4">
                                    <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
                                    Belum ada ulasan untuk course ini.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            {{-- KOLOM KANAN: HARGA & CTA --}}
            <div class="col-12 col-lg-4">
                <div class="cx-price-card">
                    <div class="text-muted small mb-1 text-uppercase fw-bold">Harga Akses Selamanya</div>
                    
                    @if(($course->price ?? 0) == 0)
                        <div class="cx-price-amount text-success">Gratis</div>
                    @else
                        <div class="cx-price-amount">
                            Rp {{ number_format($course->price, 0, ',', '.') }}
                        </div>
                    @endif

                    <p class="cx-price-label">
                        Dapatkan akses penuh ke materi, kuis, dan sertifikat kelulusan.
                    </p>

                    @if($isEnrolled)
                        <a href="{{ route('courses.learn', $course->id) }}" class="btn btn-start btn-lg shadow-sm">
                            <i class="bi bi-play-circle-fill me-2"></i> Lanjut Belajar
                        </a>
                    @else
                        <a href="{{ route('payments.checkout', ['course' => $course->id]) }}" class="btn btn-buy btn-lg shadow-sm">
                            <i class="bi bi-bag-fill me-2"></i> Beli Sekarang
                        </a>
                        <div class="text-center mt-3 small text-muted">
                            <i class="bi bi-shield-lock"></i> Pembayaran Aman & Terpercaya
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
