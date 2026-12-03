<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="@yield('description', 'Linkora puts your socials, store, videos and payments on one beautiful page. Share one link and see what people tap.')">
<meta name="theme-color" content="#7955E8">
@hasSection('title')
<title>@yield('title') · {{ config('app.name') }}</title>
@else
<title>{{ config('app.name') }} · One link for everything you share</title>
@endif
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/icon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/img/apple-touch-icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}?v=5.3.3">
{{-- Fonts and icons load without blocking the first paint (text shows in a fallback font, then swaps). --}}
<link rel="stylesheet" media="print" onload="this.media='all'" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap">
<link rel="stylesheet" media="print" onload="this.media='all'" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}?v=6.5.2">
<noscript>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}?v=6.5.2">
</noscript>
<link rel="stylesheet" href="{{ asset('assets/css/linkora.css') }}?v={{ filemtime(public_path('assets/css/linkora.css')) }}">
