@extends('layouts.clean')
@section('title', 'Edit Pengajuan Kerjasama')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit Pengajuan Kerjasama</h4>
  <a href="{{ route('partnerships.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card border shadow-sm">
  <div class="card-body">
    <form action="{{ route('partnerships.update', $partnership) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Pengaju</label>
          <input type="text" name="applicant_name" value="{{ old('applicant_name', $partnership->applicant_name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Instansi / Perusahaan</label>
          <input type="text" name="company" value="{{ old('company', $partnership->company) }}" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Kontak (Email / HP)</label>
          <input type="text" name="contact" value="{{ old('contact', $partnership->contact) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Jenis Kerjasama</label>
          <select name="partnership_type" class="form-select" required>
            @foreach(['sponsorship','distributor','reseller','co-branding','training','lainnya'] as $type)
              <option value="{{ $type }}" @selected(old('partnership_type', $partnership->partnership_type) === $type)>{{ ucfirst($type) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select" required>
            @foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $val => $label)
              <option value="{{ $val }}" @selected(old('status', $partnership->status) === $val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Catatan</label>
          <textarea name="notes" rows="4" class="form-control">{{ old('notes', $partnership->notes) }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Ganti File Proposal (PDF / DOC / DOCX, maks 5MB)</label>
          <input type="file" name="proposal_file" class="form-control" accept=".pdf,.doc,.docx">
          @if($partnership->proposal_file)
            <div class="form-text">
              File saat ini: <a href="{{ route('partnerships.download', $partnership) }}">Unduh Proposal</a>
            </div>
          @endif
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('partnerships.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui Pengajuan</button>
      </div>
    </form>
  </div>
</div>
@endsection
