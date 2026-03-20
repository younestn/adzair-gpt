<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('platform.name') }} - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #020617; color: #e2e8f0; }
        .sidebar { min-height: 100vh; background: #0f172a; border-inline-end: 1px solid rgba(148, 163, 184, .15); }
        .panel { background: #0f172a; border: 1px solid rgba(148, 163, 184, .1); }
        .stat-card { background: linear-gradient(135deg, rgba(14, 165, 233, .18), rgba(15, 23, 42, .94)); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 sidebar p-4">
            <h1 class="h4">{{ $brandName ?? 'AdzAir' }}</h1>
            <p class="small text-secondary">{{ $panelLabel ?? 'Dashboard Panel' }}</p>
            <nav class="nav flex-column gap-2 mt-4">
                @foreach (($panelLinks ?? []) as $link)
                    <a class="nav-link text-light" href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </aside>
        <main class="col-lg-10 p-4 p-lg-5">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
