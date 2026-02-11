@extends('layout')

@section('content')
    <div class="card">
        <h1>Ручная отметка посещаемости</h1>
        <p class="muted">Добавьте отметку вручную, если распознавание не сработало.</p>
    </div>

    <div class="card">
        <form method="post" action="/attendance/manual">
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
                    <label>Дата</label>
                    <input type="date" name="date" required />
                </div>
                <div>
                    <label>Время</label>
                    <input type="time" name="time" required />
                </div>
            </div>
            <div style="margin-top: 16px;">
                <button class="btn btn-accent" type="submit">Добавить отметку</button>
                <a class="btn" href="/attendance">Назад</a>
            </div>
        </form>
    </div>
@endsection
