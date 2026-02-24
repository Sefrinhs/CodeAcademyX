@extends('layouts.volt')

@section('content')
<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <h2 class="h4 neon-title">SIGN IN</h2>
          <p class="text-muted small mb-0">Welcome back, please enter your details</p>
        </div>
        <form method="POST" action="{{ route('login') }}" class="mt-3">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            @if (Route::has('password.request'))
              <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
          </div>
          <button class="btn btn-primary w-100 py-2">Login</button>
          @if (Route::has('register'))
          <p class="text-center small text-muted mt-3 mb-0">
            Don’t have an account? <a href="{{ route('register') }}">Create one</a>
          </p>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
