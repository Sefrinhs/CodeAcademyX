@extends('layouts.volt')

@section('title', 'Marketplace')

@section('content')
<div class="cx-page-shell">

    {{-- HEADER + SEARCH --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="cx-page-title mb-1">Marketplace</h2>
            <p class="cx-page-subtitle mb-0">
                Jelajahi course terbaik untuk leveling skill-mu di CodeAkademyX.
            </p>
        </div>

        {{-- SEARCH KHUSUS MARKETPLACE --}}
        <form action="{{ route('marketplace') }}" method="GET" class="cx-search input-group">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>
            <input
                type="search"
                name="q"
                class="form-control"
                placeholder="Cari kursus..."
                value="{{ request('q') }}"
            >
        </form>
    </div>

    {{-- FILTER / INFO BAR --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-gradient-primary text-white px-3 py-2">
                {{ $courses->total() }} Courses tersedia
            </span>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('marketplace') }}" 
               class="btn btn-sm cx-chip {{ !request('q') ? 'active' : '' }}">
               Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('marketplace', ['q' => $cat]) }}" 
                   class="btn btn-sm cx-chip {{ request('q') == $cat ? 'active' : '' }}">
                   {{ $cat }}
                </a>
            @endforeach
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

                        {{-- Instructor Info (New) --}}
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-2" style="width: 24px; height: 24px;">
                                @if($course->instructor->photo)
                                    <img src="{{ asset('storage/' . $course->instructor->photo) }}" 
                                         alt="{{ $course->instructor->name }}" 
                                         class="rounded-circle w-100 h-100 object-fit-cover">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($course->instructor->name) }}&background=random&color=fff&size=48" 
                                         alt="{{ $course->instructor->name }}" 
                                         class="rounded-circle w-100 h-100 object-fit-cover">
                                @endif
                            </div>
                            <span class="text-muted small text-truncate" style="max-width: 150px;">
                                {{ $course->instructor->name }}
                            </span>
                        </div>

                        {{-- Rating --}}
                        <div class="mb-3">
                            <div class="cx-rating">
                                @php $avg = $course->avgRating(); @endphp
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi {{ $i <= $avg ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                                <span class="ms-1 fw-bold text-dark">{{ $avg }}</span>
                                <span class="ms-1 text-muted">({{ $course->ratingCount() }})</span>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            @if((float)$course->price === 0.0)
                                <span class="cx-price-free">Gratis</span>
                            @else
                                <span class="cx-price">
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                </span>
                            @endif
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

    {{-- PAGINATION --}}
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

                {{-- Info halaman --}}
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

{{-- STYLE KHUSUS MARKETPLACE --}}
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
        --cx-accent: #6f42c1;
    }

    .cx-page-shell {
        margin-left: -1.8rem;
        margin-right: -1.8rem;
        margin-bottom: -1.8rem;
        padding: 24px 36px 32px;
        min-height: calc(100vh - 64px);
        background: transparent;
        color: var(--cx-text);
    }

    .cx-page-title {
        font-weight: 700;
        color: var(--cx-text);
    }

    .cx-page-subtitle {
        font-size: .9rem;
        color: var(--cx-muted);
    }

    /* SEARCH DI HEADER MARKETPLACE */
    .cx-search {
        max-width: 420px;
    }
    .cx-search .input-group-text {
        background: var(--cx-card);
        border-color: var(--cx-border);
        color: var(--cx-muted);
    }
    .cx-search .form-control {
        background: var(--cx-card);
        border-color: var(--cx-border);
        color: var(--cx-text);
        font-size: .9rem;
    }
    .cx-search .form-control::placeholder {
        color: var(--cx-muted);
    }
    .cx-search .form-control:focus {
        box-shadow: 0 0 0 1px var(--cx-primary);
        border-color: var(--cx-primary);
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
        padding: 8px; /* Maintain padding structure but lighter */
        transition: all .3s ease;
    }
    .cx-course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08); /* Light shadow */
        border-color: var(--cx-primary); /* Purple border on hover */
    }

    .cx-thumb {
        height: 160px;
        border-radius: 12px;
        background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
        overflow: hidden;
    }

    .cx-body { padding: 8px; }

    .cx-course-title {
        font-size: .95rem;
        font-weight: 700;
        color: var(--cx-text);
    }

    .cx-course-meta {
        font-size: .78rem;
        color: var(--cx-muted);
    }

    .cx-badge-level {
        font-size: .7rem;
        padding: 4px 8px;
        border-radius: 999px;
        background: var(--cx-primary-soft);
        color: var(--cx-primary);
    }

    .cx-price {
        font-weight: 700;
        font-size: .95rem;
        color: var(--slate-800);
    }

    .cx-price-free {
        font-weight: 700;
        font-size: .9rem;
        color: #059669; /* Emerald */
    }

    .cx-rating {
        font-size: .78rem;
        color: #facc15;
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
    }
    .cx-btn-primary:hover {
        background: #5a32a3;
        color: #fff;
    }

    .cx-empty-state h5 { color: var(--cx-text); }

    .pagination { margin-bottom: 0; }
    .pagination .page-link {
        background-color: var(--cx-card);
        border-color: var(--cx-border);
        color: var(--cx-muted);
        font-size: .8rem;
    }
    .pagination .page-link:hover {
        background-color: #f1f5f9;
        border-color: var(--cx-primary);
        color: var(--cx-primary);
    }
    .pagination .page-item.active .page-link {
        background: var(--cx-primary);
        border-color: var(--cx-primary);
        color: #fff;
    }
</style>
@endsection
