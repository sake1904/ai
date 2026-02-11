@extends('layout')

@section('content')
    <div class="card">
        <div class="row">
            <div>
                <h1>Посещаемость</h1>
                <div class="muted">Последние логи распознавания, импортированные из Python сервиса.</div>
            </div>
            <div style="text-align: right; align-self: center;">
                <div class="row" style="justify-content: end;">
                    <a class="btn" href="/attendance/manual">Ручная отметка</a>
                    <form method="post" action="/attendance/import">
                        @csrf
                        <button class="btn btn-accent" type="submit">Импортировать CSV</button>
                    </form>
                    <a class="btn" href="/attendance/export?start_date={{ $filters['start_date'] }}&end_date={{ $filters['end_date'] }}&group_id={{ $filters['group_id'] }}">Экспорт CSV</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <form method="get" action="/attendance">
            <div class="row">
                <div>
                    <label>Дата с</label>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] }}" />
                </div>
                <div>
                    <label>Дата по</label>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] }}" />
                </div>
                <div>
                    <label>Группа</label>
                    <select name="group_id">
                        <option value="">Все группы</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" @selected($filters['group_id'] == $group->id)>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Фильтровать</button>
                <a class="btn" href="/attendance">Сбросить</a>
            </div>
        </form>
    </div>

    @if (session('status'))
        <div class="card">
            <strong>{{ session('status') }}</strong>
        </div>
    @endif

    <div class="card">
        @if ($records->isEmpty())
            <div class="muted">Нет записей посещаемости.</div>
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
                    @foreach ($records as $record)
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
