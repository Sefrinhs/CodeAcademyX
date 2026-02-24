@extends('layouts.instructor')

@section('title', 'Tambah Quiz — ' . $course->title)

@section('content')
<div class="container-fluid py-3">

    <h3 class="fw-bold mb-1">Tambah Quiz Baru</h3>
    <p class="text-muted mb-3">
        Course: <strong>{{ $course->title }}</strong><br>
        Section: <strong>{{ $section->title }}</strong>
    </p>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- Tampilkan error validasi --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM TAMBAH QUIZ --}}
            <form action="{{ route('instructor.quizzes.store', [
                    'course'  => $course->id,
                    'section' => $section->id,
                ]) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Quiz</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu Pengerjaan (menit)</label>
                    <input type="number"
                           name="time_limit"
                           class="form-control"
                           value="{{ old('time_limit') }}"
                           min="1"
                           placeholder="Contoh: 15">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lesson / Modul yang Diuji</label>
                    <select name="lesson_id" class="form-select" required>
                        <option value="">-- Pilih Lesson --</option>
                        @foreach($section->lessons as $lesson)
                            <option value="{{ $lesson->id }}"
                                {{ old('lesson_id') == $lesson->id ? 'selected' : '' }}>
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
                        Simpan Quiz
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
