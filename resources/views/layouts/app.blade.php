<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- ================= TAMBAHKAN KODE PWA DI SINI ================= -->
        <!-- Link ke Manifest PWA -->
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#1d4ed8">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

        <!-- Registrasi Service Worker -->
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then(reg => console.log('Service Worker Berhasil Didaftarkan: ', reg.scope))
                        .catch(err => console.error('Service Worker Gagal Didaftarkan: ', err));
                });
            }
        </script>
        <!-- ============================================================= -->
    </head>
    <!-- Background dibuat hitam gelap ala studio/simulator (bg-[#090d16]) -->
    <body class="font-sans antialiased bg-[#090d16] m-0 p-0 flex justify-center items-center min-h-screen selection:bg-blue-600">
        <!-- Slot Konten Utama -->
        {{ $slot }}
    </body>
</html>