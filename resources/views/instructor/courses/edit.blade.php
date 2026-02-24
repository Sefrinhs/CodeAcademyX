@extends('layouts.instructor')

@section('title', 'Edit Course')

@section('content')
<div class="container py-4">

    <h3 class="mb-3">Edit Course</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('instructor.courses.update', $course) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- TITLE --}}
                <div class="mb-3">
                    <label class="form-label">Course Title</label>
                    <input type="text" 
                           name="title" 
                           class="form-control"
                           value="{{ old('title', $course->title) }}" 
                           required>
                </div>

                {{-- DESCRIPTION --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" 
                              rows="4"
                              class="form-control">{{ old('description', $course->description) }}</textarea>
                </div>

                {{-- CATEGORY --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" 
                           name="category" 
                           class="form-control"
                           value="{{ old('category', $course->category) }}">
                </div>

                {{-- LEVEL --}}
                <div class="mb-3">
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

                {{-- PRICE --}}
                <div class="mb-3">
                    <label class="form-label">Price ($)</label>
                    <input type="number" 
                           step="0.01"
                           name="price" 
                           class="form-control"
                           value="{{ old('price', $course->price) }}">
                </div>

                {{-- STATUS --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['draft','pending','published','archived','rejected'] as $st)
                            {{-- Instructor cannot set status to published/rejected directly unless it already is --}}
                            @if(($st === 'published' || $st === 'rejected') && $course->status !== $st)
                                @continue
                            @endif
                            
                            <option value="{{ $st }}"
                                {{ old('status', $course->status) == $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- THUMBNAIL --}}
                <div class="mb-4">
                    <label class="form-label">Thumbnail</label>
                    <input type="file" name="thumbnail" class="form-control">

                    @if($course->thumbnail)
                        <div class="mt-2 text-center bg-light p-2 rounded">
                            <img src="{{ asset('storage/'.$course->thumbnail) }}" 
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 120px;">
                        </div>
                    @endif
                </div>

                <hr class="my-4">

                {{-- CERTIFICATE BRANDING --}}
                <h5 class="mb-3 text-primary"><i class="bi bi-patch-check-fill me-2"></i>Certificate Branding</h5>
                <p class="text-muted small mb-4">You can override the global certificate design for this specific course.</p>

                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Background Template</label>
                        <input type="file" name="cert_template" class="form-control" accept="image/*">
                        @if($course->cert_template_path)
                            <div class="mt-2 text-center bg-light p-2 rounded">
                                <img src="{{ asset('storage/'.$course->cert_template_path) }}" 
                                     class="img-fluid rounded shadow-sm"
                                     style="max-height: 80px;">
                                <div class="small text-muted mt-1">Current Template</div>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Instructor Signature (PNG)</label>
                        <input type="file" name="cert_signature" class="form-control" accept="image/png">
                        @if($course->cert_signature_path)
                            <div class="mt-2 text-center bg-light p-2 rounded">
                                <img src="{{ asset('storage/'.$course->cert_signature_path) }}" 
                                     class="img-fluid"
                                     style="max-height: 40px;">
                                <div class="small text-muted mt-1">Current Signature</div>
                            </div>
                        @endif
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Accent Color (Optional)</label>
                        <input type="color" name="cert_accent_color" 
                               class="form-control form-control-color w-100" 
                               style="height: 45px;"
                               value="{{ old('cert_accent_color', $course->cert_accent_color ?? '#d4af37') }}">
                        <div class="form-text">Leave as default (#d4af37) if you want to use the platform's gold color.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <a href="{{ route('instructor.courses.index') }}" 
                       class="btn btn-light me-2">Cancel</a>

                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
