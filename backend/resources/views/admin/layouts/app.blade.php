<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        header { background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        main { max-width: 64rem; margin: 2rem auto; padding: 0 1.5rem; }
        .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; }
    </style>
</head>
<body>
    <header>
        <strong>{{ config('app.name') }} 後台管理</strong>
        <nav>
            <a href="{{ route('admin.dashboard') }}">儀表板</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
