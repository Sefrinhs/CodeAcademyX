@extends('layouts.volt')

@section('title', 'Hasil Quiz')

@section('content')
<div class="cx-result-shell">

    <div class="cx-result-card">

        <h2 class="cx-result-title mb-1">Hasil Quiz</h2>
        <p class="cx-result-subtitle mb-3">{{ $quiz->title }}</p>

        {{-- SCORE --}}
        <div class="cx-score-box mb-4">
            <div class="cx-score">{{ $attempt->score }}%</div>
            <div class="cx-status {{ $attempt->status }}">
                {{ strtoupper($attempt->status) }}
            </div>
        </div>

        <p class="small text-muted mb-3">
            Benar {{ $attempt->total_correct }} dari {{ $attempt->total_questions }} soal
        </p>

        {{-- PASS/FAIL MESSAGE --}}
        @if($attempt->status === 'passed')
            <p class="text-success text-center mb-4 fw-semibold">
                🎉 Selamat! Kamu lulus quiz ini.
            </p>
        @else
            <p class="text-danger text-center mb-4 fw-semibold">
                ❌ Kamu belum lulus. Coba lagi ya!
            </p>
        @endif

        {{-- ACTIONS --}}
        <div class="text-center mt-4 d-flex justify-content-center gap-2">
            <a href="{{ route('quizzes.take', [$course->id, $quiz->id]) }}" class="btn btn-primary">
                Coba Lagi
            </a>
            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-light">
                Kembali ke Course
            </a>
        </div>

    </div>

</div>

{{-- STYLE --}}
<style>
    .cx-result-shell {
        padding: 40px;
        margin-left: -1.8rem;
        margin-right: -1.8rem;
        background: radial-gradient(circle at top, #1e1b4b 0, #020617 80%);
        min-height: calc(100vh - 64px);
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .cx-result-card {
        background: rgba(15,23,42,0.9);
        border-radius: 20px;
        border: 1px solid rgba(148,163,184,0.3);
        padding: 32px;
        width: 100%;
        max-width: 460px;
        color: #e5e7eb;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.7);
    }

    .cx-result-title {
        font-weight: 700;
        color: #fff;
    }

    .cx-result-subtitle {
        color: #9ca3af;
        font-size: .9rem;
    }

    .cx-score-box {
        background: rgba(99,102,241,0.15);
        border: 1px solid rgba(129,140,248,0.4);
        padding: 24px;
        border-radius: 16px;
    }

    .cx-score {
        font-size: 3rem;
        font-weight: 800;
        color: #c7d2fe;
    }

    .cx-status {
        margin-top: 8px;
        font-weight: 600;
        font-size: .9rem;
        padding: 6px 12px;
        border-radius: 999px;
        display: inline-block;
    }

    .cx-status.passed {
        background: rgba(34,197,94,.2);
        color: #86efac;
        border: 1px solid rgba(34,197,94,.4);
    }

    .cx-status.failed {
        background: rgba(239,68,68,.2);
        color: #fca5a5;
        border: 1px solid rgba(239,68,68,.4);
    }
</style>
@endsection
