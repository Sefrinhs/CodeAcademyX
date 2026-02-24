@extends('layouts.volt')

@section('title','Superadmin • Instructor Request Detail')
@section('page','Instructor Request Detail')

@section('content')
<div class="container-fluid py-4">

  {{-- Breadcrumb / Back --}}
  <div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
      <a href="{{ route('superadmin.instructor_requests.index') }}" class="text-muted small">
        &laquo; Kembali ke daftar pengajuan
      </a>
      <h4 class="mb-1 mt-2">Detail Pengajuan Instructor</h4>
      <div class="text-muted">
        {{ $application->full_name }} — {{ $application->email }}
      </div>
    </div>

    {{-- Status badge --}}
    @php
      $badge = [
        'pending'  => 'bg-warning-subtle text-warning',
        'approved' => 'bg-success-subtle text-success',
        'rejected' => 'bg-danger-subtle text-danger',
      ][$application->status] ?? 'bg-secondary-subtle text-secondary';
    @endphp
    <span class="badge {{ $badge }} px-3 py-2">
      {{ ucfirst($application->status) }}
    </span>
  </div>

  {{-- Flash message --}}
  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('ok') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="row g-3">
    {{-- Kolom kiri: Data Diri --}}
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-white border-0">
          <h6 class="mb-0">Data Diri</h6>
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-4">Nama Lengkap</dt>
            <dd class="col-8">{{ $application->full_name }}</dd>

            <dt class="col-4">Email</dt>
            <dd class="col-8">{{ $application->email }}</dd>

            <dt class="col-4">No. HP</dt>
            <dd class="col-8">{{ $application->phone ?: '-' }}</dd>

            <dt class="col-4">Bidang Keahlian</dt>
            <dd class="col-8">{{ $application->expertise_area ?: '-' }}</dd>

            <dt class="col-4">Portofolio</dt>
            <dd class="col-8">
              @if($application->portfolio_url)
                <a href="{{ $application->portfolio_url }}" target="_blank">
                  {{ $application->portfolio_url }}
                </a>
              @else
                -
              @endif
            </dd>
          </dl>
        </div>
      </div>

      <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0">
          <h6 class="mb-0">Bio / Profil Singkat</h6>
        </div>
        <div class="card-body">
          <p class="mb-0">
            {{ $application->bio ?: 'Tidak ada bio yang diisi.' }}
          </p>
        </div>
      </div>
    </div>

    {{-- Kolom kanan: Info Course & Aksi --}}
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Rencana Course</h6>
          @if($application->planned_course_level)
            <span class="badge bg-secondary-subtle text-secondary">
              Level: {{ $application->planned_course_level }}
            </span>
          @endif
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-4">Judul Course</dt>
            <dd class="col-8">{{ $application->planned_course_title }}</dd>

            <dt class="col-4">Kategori</dt>
            <dd class="col-8">{{ $application->planned_course_category ?: '-' }}</dd>

            <dt class="col-12 mt-3">Deskripsi Singkat</dt>
            <dd class="col-12">
              {{ $application->planned_course_description ?: 'Tidak ada deskripsi yang diisi.' }}
            </dd>
          </dl>
        </div>
      </div>

      {{-- Aksi Approve / Reject (hanya jika pending) --}}
      @if($application->status === 'pending')
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white border-0">
            <h6 class="mb-0">Tindakan</h6>
          </div>
          <div class="card-body">
            <p class="text-muted small mb-3">
              Jika disetujui, sistem akan membuat akun baru dengan role <strong>instructor</strong> menggunakan email ini.
            </p>
            <div class="d-flex gap-2">
              {{-- Approve --}}
              <form action="{{ route('superadmin.instructor_requests.approve', $application) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menyetujui pengajuan ini?');">
                @csrf
                <button type="submit" class="btn btn-success">
                  Approve
                </button>
              </form>

              {{-- Reject --}}
              <form action="{{ route('superadmin.instructor_requests.reject', $application) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menolak pengajuan ini?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                  Reject
                </button>
              </form>
            </div>
          </div>
        </div>
      @else
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <p class="mb-0">
              Pengajuan ini sudah berstatus
              <strong>{{ ucfirst($application->status) }}</strong>.
            </p>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
