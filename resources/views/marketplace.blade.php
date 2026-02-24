@extends('layouts.volt')

@section('title', 'Marketplace')

@section('content')
<div class="cx-dashboard-wrapper"> <!-- Use dashboard wrapper for consistency -->

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="cx-page-title mb-1">Marketplace</h2>
            <p class="cx-page-subtitle mb-0">
                Jelajahi course terbaik untuk leveling skill-mu di CodeAkademyX.
            </p>
        </div>
    </div>

    {{-- FILTER / INFO BAR --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-gradient-primary text-white px-3 py-2">
                {{ $courses->total() }} Courses tersedia
            </span>
        </div>

        {{-- Bisa di-upgrade nanti ke real filter --}}
        <div class="d-flex gap-2">
            <button class="btn btn-sm cx-chip active" type="button">Semua</button>
            <button class="btn btn-sm cx-chip" type="button">Web Dev</button>
            <button class="btn btn-sm cx-chip" type="button">Data</button>
            <button class="btn btn-sm cx-chip" type="button">UI/UX</button>
        </div>
    </div>

    {{-- LIST COURSE --}}
    <div class="row g-3">
        @forelse($courses as $course)
            <div class="col-12 col-md-4 col-xl-3">
                <div class="cx-course-card h-100 position-relative">

                    {{-- Thumbnail / placeholder --}}
                    <div class="cx-thumb mb-3">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}"
                                 alt="Thumbnail {{ $course->title }}"
                                 class="w-100 h-100 object-fit-cover rounded-3">
                        @else
                            <div class="d-flex justify-content-center align-items-center h-100 text-muted">
                                <i class="bi bi-image fs-2"></i>
                            </div>
                        @endif
                    </div>

                    <div class="cx-body">
                        {{-- Title + badge level --}}
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="cx-course-title mb-0">
                                {{ $course->title }}
                            </h6>
                            @if($course->level)
                                <span class="cx-badge-level">
                                    {{ $course->level }}
                                </span>
                            @endif
                        </div>

                        {{-- Category --}}
                        <p class="cx-course-meta mb-2">
                            {{ $course->category ?? 'Umum' }}
                        </p>

                        {{-- Price --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            @if((float)$course->price === 0.0)
                                <span class="cx-price-free">Gratis</span>
                            @else
                                <span class="cx-price">
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                </span>
                            @endif

                            {{-- dummy rating, bisa diganti pakai kolom rating nanti --}}
                            <span class="cx-rating">
                                <i class="bi bi-star-fill me-1"></i>4.8
                            </span>
                        </div>

                        {{-- CTA --}}
                        <a href="{{ route('courses.show', $course->id) }}"
                           class="btn cx-btn-primary w-100">
                            Lihat Detail
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="cx-empty-state text-center py-5">
                    <h5 class="mb-1">Belum ada course di marketplace.</h5>
                    <p class="text-muted mb-3">
                        Tunggu sebentar lagi, instructor sedang menyiapkan materi terbaik.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION SELALU MUNCUL --}}
    <div class="d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination mb-0">
                {{-- Previous --}}
                <li class="page-item {{ $courses->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link"
                       href="{{ $courses->previousPageUrl() ?: '#' }}"
                       tabindex="-1">
                        « Previous
                    </a>
                </li>

                {{-- Info halaman (opsional) --}}
                <li class="page-item disabled">
                    <span class="page-link">
                        Page {{ $courses->currentPage() }} of {{ $courses->lastPage() }}
                    </span>
                </li>

                {{-- Next --}}
                <li class="page-item {{ $courses->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link"
                       href="{{ $courses->nextPageUrl() ?: '#' }}">
                        Next »
                    </a>
                </li>
            </ul>
        </nav>
    </div>

</div>

{{-- STYLE KHUSUS MARKETPLACE (setema dengan login & dashboard baru) --}}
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

    .cx-page-title {
        font-weight: 800;
        color: var(--cx-text);
    }

    .cx-page-subtitle {
        font-size: 1rem;
        color: var(--slate-600);
    }

    .cx-chip {
        border-radius: 999px;
        padding-inline: 14px;
        padding-block: 6px;
        border: 1px solid var(--cx-border);
        background: var(--cx-card);
        color: var(--cx-muted);
        font-size: .76rem;
    }
    .cx-chip.active,
    .cx-chip:hover {
        background: var(--cx-primary);
        border-color: transparent;
        color: #fff;
    }

    .cx-course-card {
        border-radius: 1rem;
        background: var(--cx-card);
        border: 1px solid var(--cx-border);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 0;
        overflow: hidden;
        transition: all .3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .cx-course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08); /* Light shadow */
        border-color: var(--cx-primary); /* Purple border on hover */
    }

    .cx-thumb {
        height: 160px;
        background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
        border-radius: 0; /* Let card radius handle it */
        overflow: hidden;
    }

    .cx-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column;}

    .cx-course-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--cx-text);
    }

    .cx-course-meta {
        font-size: .85rem;
        color: var(--cx-muted);
    }

    .cx-badge-level {
        font-size: .7rem;
        padding: 4px 8px;
        border-radius: 999px;
        background: var(--cx-primary-soft);
        color: var(--cx-primary);
        font-weight: 600;
    }

    .cx-price {
        font-weight: 700;
        font-size: 1rem;
        color: var(--slate-800);
    }

    .cx-price-free {
        font-weight: 700;
        font-size: 1rem;
        color: #059669; /* Emerald */
    }

    .cx-rating {
        font-size: .78rem;
        color: #eab308;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    .cx-btn-primary {
        border-radius: 999px;
        border: none;
        font-size: .86rem;
        font-weight: 600;
        background: var(--cx-primary);
        color: #fff;
        box-shadow: 0 4px 6px rgba(111, 66, 193, 0.2);
        margin-top: auto;
    }
    .cx-btn-primary:hover {
        background: #5a32a3; /* Keep a slightly darker manual color for hover or define var */
        color: #fff;
    }

    .cx-empty-state h5 { color: var(--slate-800); }

    /* styling tambahan buat pagination agar nyatu sama tema */
    .pagination { margin-bottom: 0; }
    .pagination .page-link {
        background-color: var(--cx-card);
        border-color: var(--cx-border);
        color: var(--cx-muted);
        font-size: .8rem;
    }
    .pagination .page-link:hover {
        background-color: #f1f5f9;
        color: var(--cx-primary);
    }
    .pagination .page-item.active .page-link {
        background: var(--cx-primary);
        border-color: var(--cx-primary);
        color: #fff;
    }
</style>
@endsection
