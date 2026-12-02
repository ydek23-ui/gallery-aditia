<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Galeri Sekolah — SMA Nusantara Cendekia')</title>
    <meta name="description" content="@yield('description', 'Galeri foto SMA Nusantara Cendekia: kegiatan belajar, fasilitas, ekstrakurikuler, dan prestasi siswa.')">
    <link rel="stylesheet" href="{{ asset('assets/gallery.css') }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%23171f2b'/%3E%3Ctext x='16' y='22' font-family='Georgia,serif' font-size='16' fill='%23f3c969' text-anchor='middle'%3EN%3C/text%3E%3C/svg%3E">
    <script>document.documentElement.classList.add('js');</script>
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @yield('content')
    @stack('scripts')
</body>
</html>
