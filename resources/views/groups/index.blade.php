@extends('layout')

@section('content')
    <div class="card">
        <div class="row">
            <div>
                <h1>Группы</h1>
                <div class="muted">Создавайте потоки и держите посвящение в порядке.</div>
            </div>
            <div style="text-align: right;">
                <a class="btn btn-accent" href="/groups/create">Добавить группу</a>
            </div>
        </div>
    </div>

    <div class="card">
        @if ($groups->isEmpty())
            <div class="muted">Группы еще не созданы.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groups as $group)
                        <tr>
                            <td><a href="/groups/{{ $group->id }}">{{ $group->name }}</a></td>
                            <td>{{ $group->is_active ? 'Активна' : 'Неактивна' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
