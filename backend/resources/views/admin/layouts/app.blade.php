<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        header { background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        nav { display: flex; align-items: center; gap: 1rem; }
        a { color: #0f172a; text-decoration: none; font-size: 0.875rem; font-weight: 500; }
        a:hover { text-decoration: underline; }
        main { max-width: 64rem; margin: 2rem auto; padding: 0 1.5rem; }
        .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; border: none; border-radius: 0.5rem; background: #0f172a; color: #ffffff; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500; cursor: pointer; }
        .btn:hover { background: #334155; }
        .btn-outline { background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f1f5f9; }
        .admin-meta { font-size: 0.875rem; color: #475569; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 0.5rem; padding: 0.75rem 1rem; font-size: 0.875rem; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.875rem; }
        th, td { text-align: left; padding: 0.75rem 1rem; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
    </style>
</head>
<body>
    <header>
        <strong>{{ config('app.name') }} 後台管理</strong>
        <nav>
            @auth('admin')
                <a href="{{ route('admin.dashboard') }}">儀表板</a>
                <span class="admin-meta">{{ Auth::guard('admin')->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline">登出</button>
                </form>
            @else
                <a href="{{ route('admin.login') }}">登入</a>
            @endauth
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
