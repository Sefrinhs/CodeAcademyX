@extends('layouts.volt')

@section('title', 'Soal Quiz — ' . $quiz->title)

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold text-light mb-1">
                Soal untuk: {{ $quiz->title }}
            </h3>
            <div class="text-muted small">
                Course: {{ $course->title }} • Section: {{ $section->title }}
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('instructor.quizzes.index', [
                    'course'  => $course->id,
                    'section' => $section->id,
                ]) }}"
               class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Daftar Quiz
            </a>

            {{-- TOMBOL TAMBAH SOAL (INI YANG TADI ERROR) --}}
            <a href="{{ route('instructor.quizzes.questions.create', [
                    'course'  => $course->id,
                    'section' => $section->id,
                    'quiz'    => $quiz->id,
                ]) }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Soal
            </a>
        </div>
    </div>

    {{-- Card daftar soal --}}
    <div class="card bg-dark border-secondary text-light">
        <div class="card-body">

            @if($questions->isEmpty())
                <p class="text-muted mb-0">
                    Belum ada soal dalam quiz ini.
                </p>
            @else
                <div class="list-group list-group-flush">
                    @foreach($questions as $index => $question)
                        <div class="list-group-item bg-dark text-light border-secondary mb-2 rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-secondary me-2">
                                        Soal {{ $index + 1 }}
                                    </span>
                                    <strong>{{ $question->question_text }}</strong>
                                </div>
                            </div>

                            {{-- Opsi jawaban --}}
                            @if($question->options && $question->options->count())
                                <ul class="mt-2 mb-0">
                                    @foreach($question->options as $optIndex => $option)
                                        <li class="{{ $option->is_correct ? 'text-success fw-semibold' : '' }}">
                                            @if($option->is_correct)
                                                <i class="bi bi-check-circle me-1"></i>
                                            @else
                                                <i class="bi bi-circle me-1"></i>
                                            @endif
                                            {{ chr(65 + $optIndex) }}. {{ $option->option_text }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
