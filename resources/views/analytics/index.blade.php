@extends('layout')

@section('content')
    <div class="card">
        <h1>Аналитика</h1>
        <p class="muted">Ключевые метрики по активности и группам.</p>
    </div>

    <div class="card">
        <form method="get" action="/analytics">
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
                <button class="btn btn-accent" type="submit">Обновить</button>
                <a class="btn" href="/analytics">Сбросить</a>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="card slim">
            <div class="pill">Сегодня</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $attendanceToday }}</h2>
            <div class="muted">Отметок за день</div>
        </div>
        <div class="card slim">
            <div class="pill">Неделя</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $attendanceWeek }}</h2>
            <div class="muted">Отметок за 7 дней</div>
        </div>
        <div class="card slim">
            <div class="pill">Вне групп</div>
            <h2 style="font-size: 32px; margin: 8px 0;">{{ $studentsWithoutGroups }}</h2>
            <div class="muted">Студентов без группы</div>
        </div>
    </div>

    <div class="card">
        <h2>Топ групп по численности</h2>
        @if ($topGroups->isEmpty())
            <div class="muted">Группы пока не созданы.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Группа</th>
                        <th>Студентов</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topGroups as $group)
                        <tr>
                            <td>{{ $group->name }}</td>
                            <td>{{ $group->students_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Дневная активность (7 дней)</h2>
        @if ($dailySeries->isEmpty())
            <div class="muted">Нет данных для графика.</div>
        @else
            @php
                $maxValue = $dailySeries->max('total') ?: 1;
            @endphp
            <div class="chart">
                @foreach ($dailySeries as $row)
                    <div class="bar-row">
                        <div class="muted">{{ $row->day }}</div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ ($row->total / $maxValue) * 100 }}%;"></div>
                        </div>
                        <div>{{ $row->total }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
