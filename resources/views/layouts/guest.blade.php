<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('platform.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0f172a; color: #e2e8f0; }
        .hero-card, .feature-card, .auth-card { background: rgba(15, 23, 42, .92); border: 1px solid rgba(148, 163, 184, .15); }
        .accent { color: #38bdf8; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary-subtle">
    <div class="container py-2">
        <a class="navbar-brand fw-bold" href="{{ route('landing') }}">{{ config('platform.name') }}</a>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('register.advertiser') }}" class="btn btn-outline-info btn-sm">{{ __('messages.register_as_advertiser') }}</a>
            <a href="{{ route('register.publisher') }}" class="btn btn-info btn-sm">{{ __('messages.register_as_publisher') }}</a>
        </div>
    </div>
</nav>
<main>
    @if (session('status'))
        <div class="container mt-3">
            <div class="alert alert-success mb-0">{{ session('status') }}</div>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
