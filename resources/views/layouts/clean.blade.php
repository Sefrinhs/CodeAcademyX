<!-- resources/views/layouts/clean.blade.php -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Pengajuan Kerjasama')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ url('/') }}">UMKM Digital</a>
    <div class="ms-auto">
      <a class="btn btn-sm btn-outline-primary" href="{{ route('partnerships.index') }}">Pengajuan</a>
    </div>
  </div>
</nav>
<main class="container py-4">
  @if(session('ok')) <div class="alert alert-success small">{{ session('ok') }}</div>@endif
  @yield('content')
</main>
</body>
</html>
