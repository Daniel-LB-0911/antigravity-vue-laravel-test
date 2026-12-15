@extends('admin.layouts.app')

@section('title', '管理員登入')

@section('content')
    <div class="card" style="max-width: 28rem; margin: 3rem auto;">
        <h1 style="margin-top: 0; font-size: 1.5rem;">後台管理員登入</h1>
        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem;">請輸入管理員帳號與密碼以進入後台</p>

        @if ($errors->any())
            <div class="error-box">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf

            <div>
                <label for="email" style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="admin@example.com"
                    style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.5rem; font-size: 0.875rem;"
                >
            </div>

            <div>
                <label for="password" style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem;">密碼</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.5rem; font-size: 0.875rem;"
                >
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 0.625rem 1rem;">登入</button>
        </form>
    </div>
@endsection
