@extends('layouts.volt')

@section('title','Instructor • Students')

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="mb-1">Students</h4>
      <div class="text-muted">Daftar students di course: <strong>{{ $course['title'] }}</strong></div>
    </div>
    <a href="{{ route('instructor.courses.index') }}" class="btn btn-light">
      Back to My Courses
    </a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Progress</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($students as $s)
            <tr>
              <td>{{ $s['name'] }}</td>
              <td>{{ $s['email'] }}</td>
              <td>{{ $s['progress'] }}%</td>
              <td>
                <span class="badge {{ $s['status']==='completed' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                  {{ $s['status'] }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-4">
                Belum ada siswa yang terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
