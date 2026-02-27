<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Shop' }}</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 0; background: #f6f7f9; color: #111827; }
        .container { max-width: 980px; margin: 0 auto; padding: 24px; }
        .topbar { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
        .topbar .container { display: flex; align-items: center; justify-content: space-between; }
        a { color: #111827; text-decoration: none; }
        .muted { color: #6b7280; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; }
        .btn { display: inline-block; border: 1px solid #111827; background: #111827; color: #fff; border-radius: 10px; padding: 8px 12px; cursor: pointer; }
        .btn-secondary { background: #fff; color: #111827; }
        .row { display: flex; gap: 10px; align-items: center; }
        .row-between { display: flex; align-items: center; justify-content: space-between; }
        .input { border: 1px solid #d1d5db; border-radius: 10px; padding: 8px 10px; width: 100%; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 10px 8px; text-align: left; }
        th { font-weight: 600; color: #374151; }
        .right { text-align: right; }
        .nowrap { white-space: nowrap; }
        .flash { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; }
        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="topbar">
    <div class="container">
        <div class="row" style="gap: 14px;">
            <a href="{{ route('products.index') }}"><strong>Shop</strong></a>
            <a href="{{ route('admin.orders.index') }}" class="muted">Admin</a>
        </div>
    </div>
</div>

<div class="container">
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
