<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Galeri Sekolah — SMK TI DWI GUNA')</title>
    <meta name="description" content="@yield('description', 'Galeri foto SMK TI DWI GUNA: kegiatan belajar, fasilitas, ekstrakurikuler, dan prestasi siswa.')">
            <link rel="stylesheet" href="{{ asset('assets/gallery.css') }}">
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <script>document.documentElement.classList.add('js');</script>
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @yield('content')
    @stack('scripts')
</body>
</html>
