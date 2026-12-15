@extends('admin.layouts.app')

@section('title', '儀表板')

@section('content')
    <div class="card" style="margin-bottom: 1.5rem;">
        <h1 style="margin-top: 0;">後台儀表板</h1>
        <p style="margin-bottom: 0.5rem;">目前系統模式：Laravel Sanctum SPA（Cookie + Session + CSRF）</p>
        <p style="margin: 0;">前端 API 端點前綴：<code>/api/*</code>，CSRF Cookie 端點：<code>/sanctum/csrf-cookie</code></p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; font-size: 1.25rem;">前台使用者列表</h2>
            <span style="font-size: 0.875rem; color: #64748b;">共 {{ $users->count() }} 位使用者</span>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>姓名</th>
                        <th>Email</th>
                        <th>註冊時間</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; padding: 2rem 1rem;">
                                目前尚無前台使用者資料
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
