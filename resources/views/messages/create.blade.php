@extends('layouts.volt')

@section('title', 'Buat Diskusi')

@section('content')

<div class="cx-page-shell cx-page-messages">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="cx-page-title mb-1">Buat Diskusi Baru</h2>
            <p class="cx-page-subtitle mb-0">
                Pilih course dan mulai thread diskusi dengan instruktur & peserta lain.
            </p>
        </div>

        <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Kembali ke Messages
        </a>
    </div>

    {{-- CARD --}}
    <div class="cx-chat-card">

        {{-- ALERT --}}
        @if(session('ok'))
            <div class="alert alert-success mb-3 py-2 px-3 small">
                {{ session('ok') }}
            </div>
        @endif

        <form action="{{ route('messages.store') }}" method="POST">
            @csrf

            {{-- COURSE --}}
            <div class="mb-3">
                <label class="form-label">Course</label>
                <select
                    name="course_id"
                    class="form-select @error('course_id') is-invalid @enderror"
                    required>
                    <option value="">-- Pilih Course --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($courses->isEmpty())
                    <div class="form-text text-muted">
                        Kamu belum terdaftar di course mana pun. Daftar course dulu untuk bisa membuka diskusi.
                    </div>
                @endif
            </div>

            {{-- JUDUL THREAD --}}
            <div class="mb-3">
                <label class="form-label">Judul Diskusi</label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    class="form-control @error('title') is-invalid @enderror"
                    placeholder="Contoh: Tanya materi Flexbox di modul 3"
                    required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- PESAN PERTAMA --}}
            <div class="mb-3">
                <label class="form-label">Pesan Pertama</label>
                <textarea
                    name="content"
                    rows="4"
                    class="form-control @error('content') is-invalid @enderror"
                    placeholder="Tulis pertanyaan atau topik diskusi awal..."
                    required>{{ old('content') }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text text-muted">
                    Pesan ini akan menjadi pesan pertama di thread dan bisa dibalas oleh instruktur maupun peserta lain.
                </div>
            </div>

            {{-- BUTTONS --}}
            <div class="mt-4 d-flex justify-content-between align-items-center">
                <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    Buat Diskusi
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ==================================
     STYLE (SAMA TONE DENGAN HALAMAN LAIN)
================================== --}}
<style>
    .cx-page-shell.cx-page-messages {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--slate-900);
    }

    .cx-page-title {
        font-weight: 800;
        color: var(--slate-900);
    }

    .cx-page-subtitle {
        font-size: 1.1rem;
        color: var(--slate-600);
    }

    .cx-chat-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        padding: 2rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .form-label {
        font-weight: 700;
        font-size: .95rem;
        color: var(--slate-800);
    }

    .form-control, .form-select {
        background-color: #fff;
        border: 1px solid var(--border-color);
        color: var(--slate-900);
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 0 3px rgba(111, 66, 193, 0.1);
    }

    .form-text {
        font-size: .85rem;
        color: var(--slate-500);
    }
</style>

@endsection
