@extends('layout')

@section('content')
    <div class="card">
        <h1>{{ $student->name }}</h1>
        <div class="row" style="margin-top: 8px;">
            <div class="pill">Внешний ID: {{ $student->external_id ?? '-' }}</div>
            <div class="pill">Email: {{ $student->email ?? '-' }}</div>
        </div>
        <div style="margin-top: 12px;">{{ $student->interests ?? 'Интересы не указаны.' }}</div>
    </div>

    <div class="card">
        <h2>Группы</h2>
        @if ($student->groups->isEmpty())
            <div class="muted">Пока нет групп.</div>
        @else
            <ul>
                @foreach ($student->groups as $group)
                    <li><a href="/groups/{{ $group->id }}">{{ $group->name }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2>Посещаемость</h2>
        @if ($student->attendanceRecords->isEmpty())
            <div class="muted">Нет записей посещаемости.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Время</th>
                        <th>Источник</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($student->attendanceRecords as $record)
                        <tr>
                            <td>{{ $record->recognized_at }}</td>
                            <td>{{ $record->source }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
