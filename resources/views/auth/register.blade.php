@extends('layout')

@section('content')
    <div class="card">
        <h1>Регистрация</h1>
        <p class="muted">Создайте новый аккаунт, роль по умолчанию: наблюдатель.</p>
    </div>

    <div class="card">
        <form method="post" action="/register">
            @csrf
            <div class="row">
                <div>
                    <label>Имя</label>
                    <input type="text" name="name" value="{{ old('name') }}" required />
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required />
                </div>
            </div>
            <div class="row" style="margin-top: 12px;">
                <div>
                    <label>Пароль</label>
                    <input type="password" name="password" required />
                </div>
                <div>
                    <label>Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" required />
                </div>
            </div>
            @if ($errors->any())
                <div style="margin-top: 12px;" class="muted">
                    {{ $errors->first() }}
                </div>
            @endif
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Создать аккаунт</button>
                <a class="btn" href="/login">Уже есть аккаунт</a>
            </div>
        </form>
    </div>
@endsection
