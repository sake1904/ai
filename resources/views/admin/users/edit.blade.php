@extends('layout')

@section('content')
    <div class="card">
        <h1>Редактировать пользователя</h1>
        <p class="muted">Обновите роль и контактные данные.</p>
    </div>

    <div class="card">
        <form method="post" action="/admin/users/{{ $user->id }}">
            @csrf
            @method('put')
            <div class="row">
                <div>
                    <label>Имя</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required />
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required />
                </div>
            </div>
            <div style="margin-top: 12px;">
                <label>Роль</label>
                <select name="role" required>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Админ</option>
                    <option value="manager" @selected(old('role', $user->role) === 'manager')>Менеджер</option>
                    <option value="viewer" @selected(old('role', $user->role) === 'viewer')>Наблюдатель</option>
                </select>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Сохранить</button>
                <a class="btn" href="/admin/users">Назад</a>
            </div>
        </form>
    </div>
@endsection
