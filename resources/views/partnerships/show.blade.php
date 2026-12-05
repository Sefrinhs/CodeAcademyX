@extends('layouts.clean')
@section('title', 'Detail Pengajuan Kerjasama')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Detail Pengajuan Kerjasama</h4>
  <div class="d-flex gap-2">
    <a href="{{ route('partnerships.edit', $partnership) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('partnerships.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Nama Pengaju</dt>
      <dd class="col-sm-9">{{ $partnership->applicant_name }}</dd>

      <dt class="col-sm-3">Instansi</dt>
      <dd class="col-sm-9">{{ $partnership->company ?: '-' }}</dd>

      <dt class="col-sm-3">Kontak</dt>
      <dd class="col-sm-9">{{ $partnership->contact }}</dd>

      <dt class="col-sm-3">Jenis Kerjasama</dt>
      <dd class="col-sm-9">{{ $partnership->partnership_type }}</dd>

      <dt class="col-sm-3">Status</dt>
      <dd class="col-sm-9">{{ ucfirst($partnership->status) }}</dd>

      <dt class="col-sm-3">Catatan</dt>
      <dd class="col-sm-9">{{ $partnership->notes ?: '-' }}</dd>

      <dt class="col-sm-3">Proposal</dt>
      <dd class="col-sm-9">
        @if($partnership->proposal_file)
          <a href="{{ route('partnerships.download', $partnership) }}" class="btn btn-sm btn-outline-secondary">Unduh Proposal</a>
        @else
          -
        @endif
      </dd>
    </dl>
  </div>
</div>
@endsection
