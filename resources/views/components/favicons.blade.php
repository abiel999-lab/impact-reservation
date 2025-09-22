@props([
  // path icon utama (default pakai public/logo.png)
  'path' => asset('logo.png'),
  // warna tema untuk address bar (Android/Windows)
  'theme' => '#2563EB',
])

<!-- Favicon / App Icons -->
<link rel="icon" type="image/png" href="{{ $path }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ $path }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $path }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ $path }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ $path }}">
<link rel="apple-touch-icon" href="{{ $path }}">
<meta name="theme-color" content="{{ $theme }}">

<!-- Optional: fallback .ico kalau ada (abaikan jika tak dipakai)
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
-->
