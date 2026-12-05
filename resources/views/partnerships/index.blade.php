<!-- resources/views/partnerships/index.blade.php -->
@extends('layouts.clean')
@section('title','Data Pengajuan Kerjasama')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Pengajuan Kerjasama</h4>
  <a href="{{ route('partnerships.create') }}" class="btn btn-primary">+ Pengajuan Baru</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama/instansi/kontak">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $v=>$l)
        <option value="{{ $v }}" @selected(request('status')===$v)>{{ $l }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-secondary w-100">Filter</button>
  </div>
</form>

<div class="table-responsive bg-white border rounded">
<table class="table table-hover align-middle mb-0">
  <thead class="table-light">
    <tr>
      <th>#</th>
      <th>Pengaju</th>
      <th>Instansi</th>
      <th>Kontak</th>
      <th>Jenis</th>
      <th>Status</th>
      <th>Proposal</th>
      <th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
  @forelse($q as $row)
    <tr>
      <td>{{ $row->id }}</td>
      <td class="fw-medium">{{ $row->applicant_name }}</td>
      <td>{{ $row->company ?: '-' }}</td>
      <td>{{ $row->contact }}</td>
      <td><span class="badge text-bg-info-subtle text-info">{{ $row->partnership_type }}</span></td>
      <td>
        @php $map=['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
        <span class="badge text-bg-{{ $map[$row->status] }}">{{ $row->status }}</span>
      </td>
      <td>
        @if($row->proposal_file)
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('partnerships.download',$row) }}">Unduh</a>
        @else
          <span class="text-muted">-</span>
        @endif
      </td>
      <td class="text-end">
        <a href="{{ route('partnerships.edit',$row) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form action="{{ route('partnerships.destroy',$row) }}" method="post" class="d-inline"
              onsubmit="return confirm('Hapus pengajuan ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
        </form>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="8" class="text-center text-muted py-4">Belum ada pengajuan kerjasama.</td>
    </tr>
  @endforelse
  </tbody>
</table>
</div>

@if($q->hasPages())
  <div class="mt-3">
    {{ $q->links() }}
  </div>
@endif
@endsection
