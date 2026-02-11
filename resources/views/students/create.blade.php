@extends('layout')

@section('content')
    <div class="card">
        <h1>Добавить студента</h1>
        <p class="muted">Создайте профиль студента перед назначением групп или распознаванием.</p>
    </div>

    <div class="card">
        <form method="post" action="/students">
            @csrf
            <div class="row">
                <div>
                    <label>Имя</label>
                    <input type="text" name="name" value="{{ old('name') }}" required />
                </div>
                <div>
                    <label>Внешний ID</label>
                    <input type="text" name="external_id" value="{{ old('external_id') }}" />
                </div>
            </div>
            <div class="row" style="margin-top: 12px;">
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" />
                </div>
            </div>
            <div style="margin-top: 12px;">
                <label>Интересы</label>
                <textarea name="interests" rows="3">{{ old('interests') }}</textarea>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Сохранить</button>
                <a class="btn" href="/students">Отмена</a>
            </div>
        </form>
    </div>
@endsection
