@extends('layouts.instructor')

@section('title', 'Quizzes — ' . $course->title)

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <h3 class="fw-bold mb-1">Quizzes — {{ $course->title }}</h3>
    <p class="text-muted mb-3">
        Section: <strong>{{ $section->title }}</strong>
    </p>

    {{-- TOMBOL TAMBAH QUIZ --}}
    <a href="{{ route('instructor.quizzes.create', [
            'course'  => $course->id,
            'section' => $section->id
        ]) }}"
       class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle me-1"></i> Tambah Quiz
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            @if($quizzes->isEmpty())

                <p class="text-muted mb-0">Belum ada quiz dalam section ini.</p>

            @else

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Quiz</th>
                                <th>Lesson</th>
                                <th>Durasi</th>
                                <th>Jumlah Soal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($quizzes as $quiz)
                                <tr>
                                    <td>
                                        <strong>{{ $quiz->title }}</strong>
                                    </td>

                                    <td>
                                        <small class="text-muted">
                                            {{ $quiz->lesson->title ?? '-' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : '-' }}
                                    </td>

                                    <td>
                                        {{ $quiz->questions->count() }} soal
                                    </td>

                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('instructor.quizzes.questions', [
                                                    'course'  => $course->id,
                                                    'section' => $section->id,
                                                    'quiz'    => $quiz->id
                                                ]) }}"
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-list-ul"></i>
                                                Kelola Soal
                                            </a>
                                            <a href="{{ route('instructor.quizzes.edit', [
                                                    'course'  => $course->id,
                                                    'section' => $section->id,
                                                    'quiz'    => $quiz->id
                                                ]) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('instructor.quizzes.destroy', [
                                                    'course'  => $course->id,
                                                    'section' => $section->id,
                                                    'quiz'    => $quiz->id
                                                ]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus quiz ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
