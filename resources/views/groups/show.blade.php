@extends('layout')

@section('content')
    <div class="card">
        <h1>{{ $group->name }}</h1>
        <div class="row" style="margin-top: 8px;">
            <div class="pill">Статус: {{ $group->is_active ? 'Активна' : 'Неактивна' }}</div>
        </div>
        <div style="margin-top: 12px;">{{ $group->description ?? 'Описание отсутствует.' }}</div>
    </div>

    <div class="card">
        <h2>Участники</h2>
        @if ($group->students->isEmpty())
            <div class="muted">В группе пока нет участников.</div>
        @else
            <ul>
                @foreach ($group->students as $student)
                    <li><a href="/students/{{ $student->id }}">{{ $student->name }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2>Добавить участника</h2>
        <form method="post" action="/groups/{{ $group->id }}/members">
            @csrf
            <div class="row">
                <div>
                    <label>Студент</label>
                    <select name="student_id" required>
                        <option value="" disabled selected>Выберите студента</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Дата вступления</label>
                    <input type="date" name="joined_at" />
                </div>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Добавить</button>
            </div>
        </form>
    </div>
@endsection
