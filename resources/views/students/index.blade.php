@extends('layout')

@section('content')
    <div class="card">
        <div class="row">
            <div>
                <h1>Студенты</h1>
                <div class="muted">Управляйте профилями, интересами и статусом посвящения.</div>
            </div>
            <div style="text-align: right;">
                <a class="btn btn-accent" href="/students/create">Добавить студента</a>
            </div>
        </div>
    </div>

    <div class="card">
        @if ($students->isEmpty())
            <div class="muted">Студенты еще не добавлены.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Внешний ID</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td><a href="/students/{{ $student->id }}">{{ $student->name }}</a></td>
                            <td>{{ $student->external_id ?? '-' }}</td>
                            <td>{{ $student->email ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
