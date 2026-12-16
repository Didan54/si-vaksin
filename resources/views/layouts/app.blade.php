<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pendaftaran Vaksinasi Internasional - BKK Kelas II Sorong')</title>

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- File CSS Eksternal -->
    <link rel="stylesheet" href="{{ asset('css/style-vaksin.css') }}?v={{ @filemtime(public_path('css/style-vaksin.css')) }}">

    <!-- Stack untuk stylesheet tambahan dari halaman -->
    @stack('styles')
</head>
<body>

    <!-- Header & Navbar -->
    @include('partials.header')

    <!-- Konten Halaman -->
    <main class="container my-4 pb-5">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Stack untuk skrip JavaScript tambahan dari halaman -->
    @stack('scripts')
</body>
</html>
