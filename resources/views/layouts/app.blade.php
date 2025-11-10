{{-- resources/views/layouts/app.blade.php --}}
<!doctype html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ERP • App')</title>

    {{-- Vendor CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- App styles (shared) --}}
    @include('layouts.partials.styles')
    @stack('head')
</head>

<body class="with-topbar">
    {{-- TOPBAR (shared) --}}
    @include('layouts.partials.topbar')

    {{-- SIDEBAR DESKTOP (shared) --}}
    @include('layouts.partials.sidebar')

    {{-- OFFCANVAS MOBILE (shared) --}}
    @include('layouts.partials.offcanvas')

    {{-- MAIN CONTENT --}}
    <main class="content-wrap">
        @include('layouts.partials.alerts')
        @yield('content')
    </main>

    {{-- Vendor JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Collapse state (shared) --}}
    @include('layouts.partials.collapse-state')

    @stack('scripts')
</body>

</html>
