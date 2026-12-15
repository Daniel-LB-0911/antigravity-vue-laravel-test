@extends('admin.layouts.app')

@section('title', '儀表板')

@section('content')
    <div class="card">
        <h1>後台儀表板</h1>
        <p>目前系統模式：Laravel Sanctum SPA（Cookie + Session + CSRF）</p>
        <p>前端 API 端點前綴：<code>/api/*</code>，CSRF Cookie 端點：<code>/sanctum/csrf-cookie</code></p>
    </div>
@endsection
