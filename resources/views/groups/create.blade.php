@extends('layout')

@section('content')
    <div class="card">
        <h1>Добавить группу</h1>
        <p class="muted">Задайте новую группу и поддерживайте активность.</p>
    </div>

    <div class="card">
        <form method="post" action="/groups">
            @csrf
            <div class="row">
                <div>
                    <label>Название</label>
                    <input type="text" name="name" value="{{ old('name') }}" required />
                </div>
                <div>
                    <label>Активна</label>
                    <select name="is_active">
                        <option value="1" selected>Да</option>
                        <option value="0">Нет</option>
                    </select>
                </div>
            </div>
            <div style="margin-top: 12px;">
                <label>Описание</label>
                <textarea name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Сохранить</button>
                <a class="btn" href="/groups">Отмена</a>
            </div>
        </form>
    </div>
@endsection
