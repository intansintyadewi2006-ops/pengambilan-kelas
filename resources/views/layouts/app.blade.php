<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAK-NG | Universitas Udayana')</title>

    {{-- Terapkan tema & state sidebar sebelum render agar tidak berkedip --}}
    <script>
        (function () {
            const savedTheme = localStorage.getItem('simak_theme') || 'dark';
            const savedDensity = localStorage.getItem('simak_density') || 'comfort';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-density', savedDensity);
        })();
    </script>

    {{-- Preconnect CDN agar Bootstrap & Icons langsung dimuat --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    {{-- Google Fonts: Plus Jakarta Sans + JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ... (seluruh isi <style> dan <body> kamu di bawah ini tetap sama persis) ... */