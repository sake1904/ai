@extends('layout')

@section('content')
    <div class="card">
        <h1>Посвящение студентов</h1>
        <p class="muted">Планируйте вступление в группы, проверяйте активность и фиксируйте результаты.</p>
    </div>

    <div class="row">
        <div class="card">
            <h2>Шаг 1. Регистрация</h2>
            <p class="muted">Создайте профили и распределите студентов по потокам.</p>
            <a class="btn" href="/students">Перейти к студентам</a>
        </div>
        <div class="card">
            <h2>Шаг 2. Распознавание</h2>
            <p class="muted">Запустите распознавание и получите отметки посещаемости.</p>
            <a class="btn" href="/face">Открыть распознавание</a>
        </div>
        <div class="card">
            <h2>Шаг 3. Аналитика</h2>
            <p class="muted">Оцените активность, вовлеченность и баланс групп.</p>
            <a class="btn" href="/analytics">Открыть аналитику</a>
        </div>
    </div>
@endsection
