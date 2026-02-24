@extends('layouts.volt')

@section('title', 'Tambah Soal — ' . $quiz->title)

@section('content')
<div class="container-fluid px-0">

    <h3 class="fw-bold text-light mb-3">
        Tambah Soal untuk: {{ $quiz->title }}
    </h3>

    <div class="card bg-dark text-light border-secondary">
        <div class="card-body">

            <form action="{{ route('instructor.quizzes.questions.store', [
                    'course'  => $course->id,
                    'section' => $section->id,
                    'quiz'    => $quiz->id,
                ]) }}"
                  method="POST">
                @csrf

                {{-- Teks Soal --}}
                <div class="mb-3">
                    <label class="form-label">Teks Soal</label>
                    <textarea name="question_text"
                              class="form-control bg-dark text-light border-secondary @error('question_text') is-invalid @enderror"
                              rows="3"
                              required>{{ old('question_text') }}</textarea>
                    @error('question_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Opsi Jawaban --}}
                <div class="mb-3">
                    <label class="form-label">Opsi Jawaban</label>

                    @for($i = 0; $i < 4; $i++)
                        <div class="input-group mb-2">
                            <span class="input-group-text bg-secondary border-secondary text-light">
                                {{ chr(65 + $i) }}
                            </span>
                            <input type="text"
                                   name="options[{{ $i }}]"
                                   class="form-control bg-dark text-light border-secondary @error('options.' . $i) is-invalid @enderror"
                                   value="{{ old('options.' . $i) }}"
                                   placeholder="Opsi {{ chr(65 + $i) }}">
                        </div>
                    @endfor

                    @error('options')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Opsi yang benar --}}
                <div class="mb-3">
                    <label class="form-label">Jawaban yang Benar</label>
                    <select name="correct_option"
                            class="form-select bg-dark text-light border-secondary @error('correct_option') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih --</option>
                        <option value="0" @selected(old('correct_option') == 0)>A</option>
                        <option value="1" @selected(old('correct_option') == 1)>B</option>
                        <option value="2" @selected(old('correct_option') == 2)>C</option>
                        <option value="3" @selected(old('correct_option') == 3)>D</option>
                    </select>
                    @error('correct_option')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('instructor.quizzes.questions', [
                            'course'  => $course->id,
                            'section' => $section->id,
                            'quiz'    => $quiz->id,
                        ]) }}"
                       class="btn btn-outline-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Soal
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
