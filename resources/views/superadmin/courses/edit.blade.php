@extends('layouts.volt')

@section('title', 'Admin • Edit Course')

@section('content')
<style>
    .edit-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .edit-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    .edit-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
    }

    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .form-label {
        font-weight: 700;
        color: #475569;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .btn-save {
        background: #2563eb;
        border: none;
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        color: white;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: #475569;
    }
</style>

<div class="edit-container">
    <div class="edit-wrapper">
        <div class="edit-header">
            <h1 class="h3 mb-1">📝 Edit Course (Admin Mode)</h1>
            <p class="mb-0 opacity-75">Modify course details as SuperAdmin</p>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('superadmin.courses.update', $course) }}" 
                      method="POST" 
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        {{-- TITLE --}}
                        <div class="col-12">
                            <label class="form-label">Course Title</label>
                            <input type="text" 
                                   name="title" 
                                   class="form-control"
                                   value="{{ old('title', $course->title) }}" 
                                   required>
                        </div>

                        {{-- SUBTITLE --}}
                        <div class="col-12">
                            <label class="form-label">Subtitle / Short Tagline</label>
                            <input type="text" 
                                   name="subtitle" 
                                   class="form-control"
                                   value="{{ old('subtitle', $course->subtitle) }}">
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" 
                                      rows="4"
                                      class="form-control">{{ old('description', $course->description) }}</textarea>
                        </div>

                        {{-- CATEGORY & LEVEL --}}
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <input type="text" 
                                   name="category" 
                                   class="form-control"
                                   value="{{ old('category', $course->category) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Level</label>
                            <select name="level" class="form-select">
                                @foreach(['Beginner','Intermediate','Advanced'] as $lvl)
                                    <option value="{{ $lvl }}"
                                        {{ old('level', $course->level) == $lvl ? 'selected' : '' }}>
                                        {{ $lvl }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- PRICE & STATUS --}}
                        <div class="col-md-6">
                            <label class="form-label">Price ($)</label>
                            <input type="number" 
                                   step="0.01"
                                   name="price" 
                                   class="form-control"
                                   value="{{ old('price', $course->price) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach(['draft','pending','published','archived','rejected'] as $st)
                                    <option value="{{ $st }}"
                                        {{ old('status', $course->status) == $st ? 'selected' : '' }}>
                                        {{ ucfirst($st) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- THUMBNAIL --}}
                        <div class="col-12">
                            <label class="form-label">Course Thumbnail</label>
                            <input type="file" name="thumbnail" class="form-control">
                            
                            @if($course->thumbnail)
                                <div class="mt-3">
                                    <p class="small text-muted mb-2">Current Thumbnail:</p>
                                    <img src="{{ asset('storage/'.$course->thumbnail) }}" 
                                         class="rounded shadow-sm"
                                         style="width: 240px; height: 135px; object-fit: cover;">
                                </div>
                            @endif
                        </div>

                        {{-- ACTIONS --}}
                        <div class="col-12 pt-3">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ route('superadmin.courses.index') }}" 
                                   class="btn btn-cancel">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-save">
                                    Update Course
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
