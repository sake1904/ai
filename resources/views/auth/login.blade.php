@extends('layout')

@section('content')
    <div class="card">
        <h1>Вход в систему</h1>
        <p class="muted">Введите доступы или создайте новый аккаунт.</p>
    </div>

    <div class="card">
        <form method="post" action="/login">
            @csrf
            <div class="row">
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required />
                </div>
                <div>
                    <label>Пароль</label>
                    <input type="password" name="password" required />
                </div>
            </div>
            <div style="margin-top: 12px;">
                <label>
                    <input type="checkbox" name="remember" />
                    Запомнить меня
                </label>
            </div>
            @if ($errors->any())
                <div style="margin-top: 12px;" class="muted">
                    {{ $errors->first() }}
                </div>
            @endif
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Войти</button>
                <a class="btn" href="/register">Регистрация</a>
            </div>
        </form>
    </div>
@endsection
