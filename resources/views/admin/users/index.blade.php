@extends('layout')

@section('content')
    <div class="card">
        <h1>Пользователи</h1>
        <p class="muted">Управление ролями и доступом.</p>
    </div>

    @if (session('status'))
        <div class="card">
            <strong>{{ session('status') }}</strong>
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td><a class="btn" href="/admin/users/{{ $user->id }}/edit">Редактировать</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
