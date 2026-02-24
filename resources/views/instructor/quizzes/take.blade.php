@extends('layouts.volt')

@section('title', 'Quiz • ' . $quiz->title)

@section('content')
<div class="cx-quiz-shell">

    {{-- HEADER QUIZ --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h2 class="cx-quiz-title mb-1">{{ $quiz->title }}</h2>
            <p class="cx-quiz-subtitle mb-0">
                Course: {{ $course->title }}<br>
                Passing score: <span class="text-info">{{ $quiz->passing_score }}%</span>
                @if($quiz->duration_minutes)
                    • Durasi: <span class="text-warning">{{ $quiz->duration_minutes }} menit</span>
                @endif
            </p>
        </div>

        {{-- (Opsional) badge info --}}
        <span class="badge rounded-pill bg-primary-subtle text-primary">
            Quiz Attempt
        </span>
    </div>

    {{-- INFO BOX --}}
    <div class="cx-quiz-info mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="cx-quiz-bullet">!</div>
            <div>
                <div class="fw-semibold text-light">Petunjuk</div>
                <ul class="mb-0 small text-muted">
                    <li>Pilih <strong>1 jawaban</strong> yang paling benar untuk setiap soal.</li>
                    <li>Gunakan tombol <strong>"Kirim Jawaban"</strong> di bawah setelah kamu selesai.</li>
                    @if($quiz->duration_minutes)
                        <li>Perhatikan durasi: <strong>{{ $quiz->duration_minutes }} menit</strong>.</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    {{-- FORM QUIZ --}}
    <form
        action="{{ route('student.quizzes.submit', [$course->id, $quiz->id]) }}"
        method="POST"
    >
        @csrf

        @foreach($questions as $index => $question)
            <div class="cx-question-card mb-3">
                <div class="cx-question-header">
                    <span class="cx-question-number">{{ $index + 1 }}</span>
                    <p class="mb-0">{{ $question->question_text }}</p>
                </div>

                <div class="cx-answer-list mt-3">
                    @foreach($question->answers as $answer)
                        <label class="cx-answer-item">
                            <input
                                type="radio"
                                name="answers[{{ $question->id }}]"
                                value="{{ $answer->id }}"
                            >
                            <span>{{ $answer->answer_text }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- JIKA BELUM ADA SOAL --}}
        @if($questions->isEmpty())
            <div class="cx-empty-state text-center py-5">
                <h5 class="mb-1">Belum ada soal untuk quiz ini.</h5>
                <p class="text-muted mb-0">
                    Silakan hubungi instructor untuk menambahkan soal.
                </p>
            </div>
        @else
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-light">
                    ← Kembali ke Course
                </a>

                <button type="submit" class="btn cx-btn-submit">
                    <i class="bi bi-send-check me-1"></i> Kirim Jawaban
                </button>
            </div>
        @endif
    </form>

</div>

{{-- STYLE KHUSUS QUIZ --}}
<style>
    .cx-quiz-shell {
        margin-left: -1.8rem;
        margin-right: -1.8rem;
        margin-bottom: -1.8rem;
        padding: 24px 36px 32px;
        min-height: calc(100vh - 64px);
        background: radial-gradient(circle at top left, #1f2937 0, #020617 50%, #020617 100%);
        color: #e5e7eb;
    }

    .cx-quiz-title {
        font-weight: 700;
        color: #f9fafb;
    }

    .cx-quiz-subtitle {
        font-size: .9rem;
        color: #9ca3af;
    }

    .cx-quiz-info {
        border-radius: 16px;
        border: 1px solid rgba(148,163,184,0.4);
        background: radial-gradient(circle at top, rgba(37,99,235,0.12), transparent 70%)
                    linear-gradient(135deg, rgba(15,23,42,0.96), rgba(15,23,42,0.94));
        padding: 14px 16px;
    }

    .cx-quiz-bullet {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        background: rgba(59,130,246,0.18);
        border: 1px solid rgba(59,130,246,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bfdbfe;
        font-weight: 700;
    }

    .cx-question-card {
        border-radius: 16px;
        border: 1px solid rgba(148,163,184,0.3);
        background: linear-gradient(135deg, rgba(15,23,42,0.98), rgba(15,23,42,0.92));
        padding: 14px 16px 10px;
        box-shadow: 0 16px 40px rgba(15,23,42,0.85);
    }

    .cx-question-header {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
        font-size: .95rem;
        color: #e5e7eb;
    }

    .cx-question-number {
        width: 26px;
        height: 26px;
        border-radius: 999px;
        background: rgba(99,102,241,0.15);
        border: 1px solid rgba(129,140,248,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .8rem;
        font-weight: 600;
        color: #c7d2fe;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .cx-answer-list {
        display: flex;
        flex-direction: column;
        gap: .5rem;
    }

    .cx-answer-item {
        display: flex;
        align-items: center;
        gap: .55rem;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: .9rem;
        color: #e5e7eb;
        background: rgba(15,23,42,0.9);
        border: 1px solid rgba(55,65,81,0.8);
        cursor: pointer;
        transition: all .12s ease-out;
    }

    .cx-answer-item input[type="radio"] {
        accent-color: #6366f1;
        margin: 0;
    }

    .cx-answer-item:hover {
        border-color: rgba(129,140,248,0.9);
        background: radial-gradient(circle at left, rgba(99,102,241,0.28), rgba(15,23,42,0.96));
    }

    .cx-btn-submit {
        border-radius: 999px;
        padding-inline: 22px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border: none;
        color: #ecfdf5;
        box-shadow: 0 12px 32px rgba(22,163,74,0.55);
        font-weight: 500;
        font-size: .9rem;
    }

    .cx-btn-submit:hover {
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #ecfdf5;
    }

    .cx-empty-state h5 { color: #e5e7eb; }
</style>
@endsection
