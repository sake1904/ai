@extends('layout')

@section('content')
    <div class="card">
        <div class="row">
            <div>
                <h1>Дашборд посвящения</h1>
                <p class="muted">Живой срез по студентам, группам и активности распознавания.</p>
            </div>
            <div style="text-align: right; align-self: center;">
                <a class="btn btn-accent" href="/face">Запустить распознавание</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="card slim">
            <div class="pill">Студенты</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $studentCount }}</h2>
            <div class="muted">Зарегистрированные профили</div>
        </div>
        <div class="card slim">
            <div class="pill">Группы</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $groupCount }}</h2>
            <div class="muted">Активные группы</div>
        </div>
        <div class="card slim">
            <div class="pill">Активность</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $recentAttendance->count() }}</h2>
            <div class="muted">Недавние отметки</div>
        </div>
    </div>

    <div class="card">
        <div class="row" style="align-items: center;">
            <div>
                <h2>Последние отметки</h2>
                <p class="muted">Последние события распознавания за сегодня.</p>
            </div>
            <div style="text-align: right;">
                <a class="btn" href="/attendance">Смотреть все</a>
            </div>
        </div>
        @if ($recentAttendance->isEmpty())
            <div class="muted">Пока нет записей посещаемости.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Студент</th>
                        <th>Время</th>
                        <th>Источник</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentAttendance as $record)
                        <tr>
                            <td>{{ $record->student->name ?? 'Неизвестно' }}</td>
                            <td>{{ $record->recognized_at }}</td>
                            <td>{{ $record->source }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
