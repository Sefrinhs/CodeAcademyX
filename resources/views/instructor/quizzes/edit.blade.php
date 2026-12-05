@extends('layouts.instructor')

@section('title', 'Edit Quiz — ' . $course->title)

@section('content')
<div class="container-fluid py-3">

    <h3 class="fw-bold mb-1">Edit Quiz</h3>
    <p class="text-muted mb-3">
        Course: <strong>{{ $course->title }}</strong><br>
        Section: <strong>{{ $section->title }}</strong>
    </p>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('instructor.quizzes.update', [
                    'course'  => $course->id,
                    'section' => $section->id,
                    'quiz'    => $quiz->id,
                ]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Quiz</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $quiz->title) }}"
                           required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Pengerjaan (menit)</label>
                        <input type="number"
                               name="time_limit"
                               class="form-control"
                               value="{{ old('time_limit', $quiz->time_limit) }}"
                               min="1"
                               placeholder="Contoh: 15">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nilai Kelulusan (%)</label>
                        <input type="number"
                               name="passing_score"
                               class="form-control"
                               value="{{ old('passing_score', $quiz->passing_score ?? 70) }}"
                               min="0"
                               max="100">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lesson / Modul yang Diuji</label>
                    <select name="lesson_id" class="form-select" required>
                        <option value="">-- Pilih Lesson --</option>
                        @foreach($lessons as $lesson)
                            <option value="{{ $lesson->id }}"
                                @selected(old('lesson_id', $quiz->lesson_id) == $lesson->id)>
                                {{ $lesson->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('instructor.quizzes.index', [
                            'course'  => $course->id,
                            'section' => $section->id,
                        ]) }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
