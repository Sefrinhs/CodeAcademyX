@extends('layouts.instructor')

@section('title','Buat Course Baru')

@section('content')

<style>
    /* ===== MODERN LIGHT THEME - MATCHING PROFILE ===== */
    .course-create-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .course-create-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Header Section */
    .course-header {
        background: var(--blue-primary);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 51, 102, 0.4);
    }

    .course-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .course-header p {
        opacity: 0.95;
        font-size: 1rem;
        margin-bottom: 0;
    }

    .header-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Main Card */
    .course-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
    }

    /* Form Styling */
    .form-section {
        margin-bottom: 2rem;
    }

    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
    }

    .form-section-title i {
        width: 36px;
        height: 36px;
        background: var(--blue-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        margin-right: 0.75rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 0.25rem;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: white;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--blue-primary);
        box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
    }

    .form-control::placeholder {
        color: #94a3b8;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .input-group {
        display: flex;
    }

    .input-group-text {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        border-right: none;
        border-radius: 10px 0 0 10px;
        padding: 0.875rem 1rem;
        color: #64748b;
        font-weight: 600;
    }

    .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }

    .form-text {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.5rem;
        display: block;
    }

    /* Buttons */
    .btn {
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .btn-primary {
        background: var(--blue-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 51, 102, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }

    .btn-outline {
        background: white;
        color: var(--blue-primary);
        border: 2px solid var(--blue-primary);
    }

    .btn-outline:hover {
        background: var(--blue-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #e2e8f0;
    }

    /* Alert */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: flex-start;
    }

    .alert i {
        margin-right: 0.75rem;
        font-size: 1.2rem;
        margin-top: 0.1rem;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    .alert ul {
        margin: 0.5rem 0 0 0;
        padding-left: 1.25rem;
    }

    .alert li {
        margin-bottom: 0.25rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .course-create-container {
            padding: 1.5rem 0.75rem;
        }

        .course-header {
            padding: 2rem 1.5rem;
        }

        .course-header h1 {
            font-size: 1.5rem;
        }

        .course-card {
            padding: 1.5rem;
        }

        .btn-group {
            flex-direction: column-reverse;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="course-create-container">
    <div class="course-create-wrapper">

        {{-- Header --}}
        <div class="course-header">
            <div class="header-badge">
                <i class="bi bi-plus-circle-fill me-1"></i>
                Buat Course Baru
            </div>
            <h1>📚 Buat Course Baru</h1>
            <p>Lengkapi informasi dasar course Anda. Setelah disimpan, Anda bisa menambahkan section dan lesson.</p>
        </div>

        {{-- Error Alert --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Ups! Ada beberapa kesalahan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Main Form Card --}}
        <div class="course-card">
            <form id="create-course-form" action="{{ route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Basic Information Section --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-info-circle-fill"></i>
                        Informasi Dasar
                    </div>

                    <div class="row g-3">
                        {{-- Title --}}
                        <div class="col-md-12">
                            <label class="form-label">
                                Judul Course
                                <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control"
                                   placeholder="Contoh: Dasar-Dasar Pemrograman Web"
                                   value="{{ old('title') }}" 
                                   required>
                            <small class="form-text">Buat judul yang menarik dan deskriptif</small>
                        </div>

                        {{-- Category --}}
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <input type="text" 
                                   name="category" 
                                   class="form-control"
                                   placeholder="Contoh: Web Development, UI/UX Design"
                                   value="{{ old('category') }}">
                        </div>

                        {{-- Level --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Level
                                <span class="required">*</span>
                            </label>
                            <select name="level" class="form-select" required>
                                <option value="">Pilih level kesulitan</option>
                                <option value="Beginner" {{ old('level')=='Beginner'?'selected':'' }}>Beginner</option>
                                <option value="Intermediate" {{ old('level')=='Intermediate'?'selected':'' }}>Intermediate</option>
                                <option value="Advanced" {{ old('level')=='Advanced'?'selected':'' }}>Advanced</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Pricing & Status Section --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-tag-fill"></i>
                        Harga & Status
                    </div>

                    <div class="row g-3">
                        {{-- Price --}}
                        <div class="col-md-4">
                            <label class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       name="price" 
                                       class="form-control"
                                       placeholder="0"
                                       min="0"
                                       value="{{ old('price', 0) }}">
                            </div>
                            <small class="form-text">Kosongkan atau isi 0 untuk course gratis</small>
                        </div>

                        {{-- Thumbnail (NEW) --}}
                        <div class="col-md-4">
                            <label class="form-label">Thumbnail</label>
                            <input type="file" name="thumbnail" class="form-control" accept="image/*">
                            <small class="form-text">Format: JPG, PNG, max 2MB</small>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4">
                            <label class="form-label">
                                Status Publikasi
                                <span class="required">*</span>
                            </label>
                            <select name="status" class="form-select" required>
                                <option value="draft" {{ old('status')=='draft'?'selected':'' }}>Draft (Simpan Sementara)</option>
                                <option value="pending" {{ old('status')=='pending'?'selected':'' }}>Pending (Ajukan Review Admin)</option>
                            </select>
                            <small class="form-text">Review Admin diperlukan untuk status Published</small>
                        </div>
                    </div>
                </div>

                {{-- Description Section --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-file-text-fill"></i>
                        Deskripsi Course
                    </div>

                    <div class="row g-3">
                        {{-- Short Description --}}
                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="short_description" 
                                      class="form-control" 
                                      rows="3"
                                      placeholder="Ringkasan singkat yang akan ditampilkan di card course (maksimal 2-3 kalimat)">{{ old('short_description') }}</textarea>
                        </div>

                        {{-- Full Description --}}
                        <div class="col-12">
                            <label class="form-label">Deskripsi Lengkap</label>
                            <textarea name="full_description" 
                                      class="form-control" 
                                      rows="6"
                                      placeholder="Jelaskan secara detail tentang course ini:&#10;- Apa yang akan dipelajari&#10;- Siapa target audience&#10;- Skill apa yang akan didapat&#10;- Prerequisite (jika ada)">{{ old('full_description') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="btn-group">
                    <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline">
                        <i class="bi bi-arrow-left"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Simpan & Lanjutkan
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
