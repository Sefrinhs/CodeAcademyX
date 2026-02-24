<!

{{-- start css --}}

    <link type="text/css" href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('assets-admin/css/custom.css') }}" rel="stylesheet">

{{-- end CSS --}}\

{{-- start navbar --}}
    <nav class="navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">...</nav>
    </nav>

    <nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
    {{-- end sidebar --}}
    </nav>

    <main class="content">

{{-- start header --}}
    <nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">...</nav>
    </nav>
{{-- end header --}}

{{-- start main content --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">...</div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow mb-4">
    </div>
{{-- end main content --}}

{{-- start footer --}}
    <footer class="bg-white rounded shadow p-5 mb-4 mt-4">
    </footer>
{{-- end footer --}}

{{-- start js --}}

    <script src="{{ asset('assets-admin/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets-admin/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('assets-admin/vendor/onscreen/dist/on-screen.umd.min.js') }}"></script>

{{-- end js --}}


<body>
{{-- start sidebar --}}
    @include('layouts.admin.sidebar')
{{-- end sidebar --}}

<main class="content">

{{-- start header --}}
    @include('layouts.admin.header')
{{-- end header --}}

{{-- start main content --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow mb-4">
    </div>
{{-- end main content --}}

{{-- start footer --}}
    @include('layouts.admin.footer')
{{-- end footer --}}

</main>

{{-- start js --}}
    @include('layouts.admin.js')
{{-- end js --}}



@extends('layouts.admin.app')

@section('content')
{{-- start main content --}}
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow mb-4">
</div>
{{-- end main content --}}
@endsection

</body>
</html>