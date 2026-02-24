@extends('layouts.instructor')

@section('title', 'Kelola Konten • ' . $course->title)

@push('head')
<style>
    /* Ensure white background for the entire page */
    body {
        background: #ffffff !important;
    }
    
    .content {
        background: #ffffff !important;
    }
    
    /* Ensure modals have proper styling */
    .modal-content {
        background: #ffffff;
        border: 1px solid #e2e8f0;
    }
    
    .modal-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }
    
    /* Styling for buttons to match instructor theme */
    .btn-primary {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }
    
    .btn-primary:hover {
        background: #1e40af;
        border-color: #1e40af;
    }
    
    .btn-outline-primary {
        color: #1d4ed8;
        border-color: #1d4ed8;
    }
    
    .btn-outline-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }
    
    /* Accordion styling */
    .accordion-button:not(.collapsed) {
        background-color: #eff6ff;
        color: #1e40af;
    }
    
    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(29, 78, 216, 0.25);
        border-color: #1d4ed8;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Kelola Konten</h3>
            <div class="text-muted">
                Course: <strong>{{ $course->title }}</strong>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Course Saya
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateSection">
                <i class="bi bi-plus-circle me-1"></i> Tambah Section
            </button>
        </div>
    </div>

    {{-- Info Course --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $course->title }}</h5>
                    <p class="mb-2 text-muted">{{ $course->subtitle ?? 'Belum ada deskripsi singkat.' }}</p>

                    <div class="d-flex flex-wrap gap-3 small">
                        <div>
                            <span class="text-muted d-block">Kategori</span>
                            <strong>{{ $course->category ?? '-' }}</strong>
                        </div>
                        <div>
                            <span class="text-muted d-block">Level</span>
                            <strong>{{ $course->level ?? '-' }}</strong>
                        </div>
                        <div>
                            <span class="text-muted d-block">Harga</span>
                            <strong>Rp {{ number_format($course->price ?? 0,0,',','.') }}</strong>
                        </div>
                        <div>
                            <span class="text-muted d-block">Status</span>
                            <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'secondary' }}">
                                {{ ucfirst($course->status ?? 'draft') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-muted d-block">Total Section</span>
                            <strong>{{ $course->sections->count() }}</strong>
                        </div>
                        <div>
                            <span class="text-muted d-block">Total Lesson</span>
                            <strong>{{ $course->sections->flatMap->lessons->count() }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section & Lesson --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h6 class="mb-0">Daftar Section & Modul / Video</h6>
        </div>

        <div class="card-body">

            @if($course->sections->isEmpty())
                <div class="text-center text-muted py-4">
                    Belum ada section.  
                    <br>
                    <button class="btn btn-sm btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalCreateSection">
                        Tambah Section Pertama
                    </button>
                </div>
            @else
                <div class="accordion" id="accordionSections">
                    @foreach($course->sections->sortBy('sort_order') as $section)
                        <div class="accordion-item mb-2 border">
                            <h2 class="accordion-header" id="heading-{{ $section->id }}">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $section->id }}"
                                        aria-expanded="false"
                                        aria-controls="collapse-{{ $section->id }}">
                                    <div class="d-flex flex-column flex-md-row w-100 justify-content-between align-items-md-center">
                                        <div>
                                            <span class="badge bg-light text-muted me-2">
                                                Section {{ $loop->iteration }}
                                            </span>
                                            <strong>{{ $section->title }}</strong>
                                        </div>
                                        <div class="small text-muted mt-2 mt-md-0">
                                            {{ $section->lessons->count() }} modul / video
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse-{{ $section->id }}"
                                 class="accordion-collapse collapse"
                                 aria-labelledby="heading-{{ $section->id }}"
                                 data-bs-parent="#accordionSections">
                                <div class="accordion-body">

                                    {{-- Aksi Section --}}
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="small text-muted">
                                            Urutan: {{ $section->sort_order ?? $loop->iteration }}
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditSection-{{ $section->id }}">
                                                <i class="bi bi-pencil me-1"></i> Edit Section
                                            </button>
                                            <form action="{{ route('instructor.sections.destroy', [$course, $section]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus section ini beserta semua modul di dalamnya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="bi bi-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Tabel Lessons di dalam Section ini --}}
                                    <div class="table-responsive mb-3">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead class="table-light">
                                            <tr>
                                                <th style="width:40px">#</th>
                                                <th>Judul Modul / Video</th>
                                                <th style="width:120px">Tipe</th>
                                                <th style="width:120px">Durasi</th>
                                                <th style="width:100px">Status</th>
                                                <th class="text-end" style="width:160px">Aksi</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($section->lessons->sortBy('sort_order') as $lesson)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $lesson->title }}</div>
                                                        @if($lesson->type === 'video' && $lesson->video_url)
                                                            <div class="small text-muted">
                                                                <i class="bi bi-play-circle me-1"></i>
                                                                {{ $lesson->video_url }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary-subtle text-secondary text-capitalize">
                                                            {{ $lesson->type ?? 'modul' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $lesson->duration_minutes ? $lesson->duration_minutes . ' menit' : '-' }}
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $lesson->status === 'published' ? 'success' : 'secondary' }}">
                                                            {{ ucfirst($lesson->status ?? 'draft') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-secondary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalEditLesson-{{ $lesson->id }}">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <form action="{{ route('instructor.lessons.destroy', [$course, $section, $lesson]) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Hapus modul / video ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-danger">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>


                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-muted text-center py-3">
                                                        Belum ada modul / video pada section ini.
                                                    </td>
                                                </tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Tombol tambah lesson & kelola quiz di section ini --}}
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalCreateLesson-{{ $section->id }}">
                                            <i class="bi bi-plus-circle me-1"></i> Tambah Modul / Video
                                        </button>

                                        {{-- Kelola Quiz untuk section ini --}}
                                        <a href="{{ route('instructor.quizzes.index', [$course->id, $section->id]) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-question-circle me-1"></i> Kelola Quiz Section Ini
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>





                    @endforeach
                </div>
            @endif
        </div>
    </div>


    {{-- MODALS LOOP (Moved to end of file to fix backdrop/z-index issues) --}}
    @foreach($course->sections as $section)
        {{-- Modal Edit Section --}}
        <div class="modal fade" id="modalEditSection-{{ $section->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h6 class="modal-title">Edit Section</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('instructor.sections.update', [$course, $section]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Judul Section</label>
                                <input type="text" name="title" class="form-control"
                                       value="{{ old('title', $section->title) }}" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Urutan</label>
                                <input type="number" name="sort_order"
                                       value="{{ old('sort_order', $section->sort_order ?? $loop->index + 1) }}"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Create Lesson --}}
        <div class="modal fade" id="modalCreateLesson-{{ $section->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h6 class="modal-title">Tambah Modul / Video ke: {{ $section->title }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('instructor.lessons.store', [$course, $section]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Judul Modul / Video</label>
                                    <input type="text" name="title" class="form-control"
                                           value="{{ old('title') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tipe Konten</label>
                                    <select name="type" class="form-select" required onchange="toggleLessonInput(this)">
                                        <option value="video" selected>Video</option>
                                        <option value="text">Teks / Artikel</option>
                                        <option value="file">File Download</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <div class="div-input-video">
                                        <label class="form-label">URL Video (YouTube, Vimeo, dll)</label>
                                        <input type="text" name="video_url" class="form-control"
                                               value="{{ old('video_url') }}"
                                               placeholder="https://...">
                                    </div>
                                    <div class="div-input-file d-none">
                                        <label class="form-label">Upload File Materi</label>
                                        <input type="file" name="file_upload" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Durasi (menit)</label>
                                    <input type="number" min="0" name="duration_minutes"
                                           value="{{ old('duration_minutes') }}"
                                           class="form-control" placeholder="contoh: 10">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Urutan</label>
                                    <input type="number" name="sort_order"
                                           value="{{ old('sort_order', $section->lessons->count() + 1) }}"
                                           class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Deskripsi / Konten Artikel</label>
                                    <textarea name="description" class="form-control" rows="8" placeholder="Tulis deskripsi video atau isi lengkap artikel pelajaran di sini...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @foreach($section->lessons as $lesson)
            {{-- Modal Edit Lesson --}}
            <div class="modal fade" id="modalEditLesson-{{ $lesson->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header">
                            <h6 class="modal-title">Edit Modul / Video</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('instructor.lessons.update', [$course, $section, $lesson]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Judul</label>
                                        <input type="text" name="title" class="form-control"
                                               value="{{ old('title', $lesson->title) }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tipe Konten</label>
                                        <select name="type" class="form-select" required onchange="toggleLessonInput(this)">
                                            <option value="video" {{ $lesson->type === 'video' ? 'selected' : '' }}>Video</option>
                                            <option value="text" {{ $lesson->type === 'text' ? 'selected' : '' }}>Teks / Artikel</option>
                                            <option value="file" {{ $lesson->type === 'file' ? 'selected' : '' }}>File Download</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="div-input-video {{ $lesson->type !== 'video' ? 'd-none' : '' }}">
                                            <label class="form-label">URL Video</label>
                                            <input type="text" name="video_url" class="form-control"
                                                   value="{{ old('video_url', $lesson->video_url) }}"
                                                   placeholder="https://...">
                                        </div>
                                        <div class="div-input-file {{ $lesson->type !== 'file' ? 'd-none' : '' }}">
                                            <label class="form-label">Upload File (Ganti)</label>
                                            <input type="file" name="file_upload" class="form-control">
                                            @if($lesson->file_path)
                                                <div class="form-text text-success small">
                                                    <i class="bi bi-check-circle"></i> File saat ini: {{ basename($lesson->file_path) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Durasi (menit)</label>
                                        <input type="number" min="0" name="duration_minutes"
                                               value="{{ old('duration_minutes', $lesson->duration_minutes) }}"
                                               class="form-control" placeholder="contoh: 15">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="draft" {{ $lesson->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="published" {{ $lesson->status === 'published' ? 'selected' : '' }}>Published</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Urutan</label>
                                        <input type="number" name="sort_order"
                                               value="{{ old('sort_order', $lesson->sort_order) }}"
                                               class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Deskripsi / Konten Artikel</label>
                                        <textarea name="description" class="form-control" rows="8" placeholder="Tulis deskripsi video atau isi lengkap artikel pelajaran di sini...">{{ old('description', $lesson->content ?? $lesson->description /* fallback if not mapped yet in old logic */) }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    {{-- Modal Create Section (global) --}}
    <div class="modal fade" id="modalCreateSection" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h6 class="modal-title">Tambah Section Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('instructor.sections.store', $course) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul Section</label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ old('title') }}" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Urutan</label>
                            <input type="number" name="sort_order"
                                   value="{{ old('sort_order', $course->sections->count() + 1) }}"
                                   class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    function toggleLessonInput(select) {
        const row = select.closest('.row');
        if(!row) return;

        const videoDiv = row.querySelector('.div-input-video');
        const fileDiv  = row.querySelector('.div-input-file');

        if (!videoDiv || !fileDiv) return;

        if (select.value === 'file') {
            videoDiv.classList.add('d-none');
            fileDiv.classList.remove('d-none');
        } else if (select.value === 'video') {
            videoDiv.classList.remove('d-none');
            fileDiv.classList.add('d-none');
        } else {
            // Text or others
            videoDiv.classList.add('d-none');
            fileDiv.classList.add('d-none');
        }
    }
</script>
@endsection
