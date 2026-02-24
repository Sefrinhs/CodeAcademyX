@extends('layouts.volt')

@section('title', 'Progress Belajar')

@section('content')
@section('content')
<div class="cx-dashboard-wrapper">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
        <div>
            <h2 class="cx-page-title mb-1">Progress Belajar</h2>
            <p class="cx-page-subtitle mb-0">
                Lihat perkembanganmu di setiap course yang sedang diikuti.
            </p>
        </div>

        @if(count($progressData))
            <span class="badge rounded-pill px-3 py-2" style="background: #6f42c1; color: white;">
                {{ count($progressData) }} Course aktif
            </span>
        @endif
    </div>

    {{-- LIST PROGRESS --}}
    @forelse($progressData as $item)
        <div class="cx-progress-card mb-4">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <div class="cx-progress-course">
                        {{ $item['course'] }}
                    </div>
                    <div class="cx-progress-meta">
                        {{ $item['category'] ?? 'General' }} ·
                        {{ $item['completed'] }} / {{ $item['total'] }} lesson selesai
                    </div>
                </div>

                <div class="text-end">
                    <div class="cx-progress-percent">
                        {{ $item['percent'] }}%
                    </div>
                </div>
            </div>

            <div class="cx-progress-bar-wrap">
                <div class="cx-progress-bar-fill"
                     style="width: {{ $item['percent'] }}%;"></div>
            </div>
        </div>
    @empty
        <div class="cx-progress-empty text-center py-5">
            <h5 class="text-dark mb-2">Belum ada progress.</h5>
            <p class="text-muted mb-0 small">
                Ikuti course di Marketplace untuk mulai mencatat progress belajar.
            </p>
        </div>
    @endforelse

</div>

{{-- STYLE HALAMAN PROGRESS --}}
<style>
    .cx-dashboard-wrapper {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--slate-900);
    }

    .cx-page-title{
        font-weight: 800;
        color: var(--slate-900);
    }
    .cx-page-subtitle{
        font-size: 1rem;
        color: var(--slate-600);
    }

    .cx-progress-card{
        background: var(--white);
        border-radius: 1rem;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .cx-progress-course{
        font-size: 1rem;
        font-weight: 700;
        color: var(--slate-900);
        text-transform: uppercase;
        letter-spacing: .04em;
    }
    .cx-progress-meta{
        font-size: .85rem;
        color: var(--slate-600);
    }
    .cx-progress-percent{
        font-size: 1.5rem;
        font-weight: 800;
        color: #6f42c1; /* Purple */
    }

    .cx-progress-bar-wrap{
        position: relative;
        margin-top: 1rem;
        height: 8px;
        border-radius: 999px;
        background: #e2e8f0; /* Slate 200 */
        overflow: hidden;
        box-shadow: none;
    }
    .cx-progress-bar-fill{
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        border-radius: 999px;
        background: #6f42c1;
        box-shadow: none;
        transition: width .25s ease-out;
    }

    .cx-progress-empty h5{
        font-weight: 600;
        color: var(--slate-800);
    }
</style>
@endsection
