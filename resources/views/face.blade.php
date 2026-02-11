@extends('layout')

@section('content')
    <div class="card">
        <h1>Распознавание лиц</h1>
        <div class="muted">Запустите распознавание в Python, затем импортируйте посещаемость или загрузите фото.</div>
    </div>

    @if (session('status'))
        <div class="card">
            <strong>{{ session('status') }}</strong>
        </div>
    @endif

    @if (session('error'))
        <div class="card">
            <strong>Ошибка сервиса:</strong>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <div class="row">
        <div class="card">
            <h2>Запуск камеры</h2>
            <p class="muted">Вызывает эндпойнт Python <code>/start</code> и ждет, пока вы нажмете ESC.</p>
            <form action="/face/start" method="post">
                @csrf
                <button type="submit" class="btn btn-accent">Запустить распознавание (Python камера)</button>
            </form>
        </div>
        <div class="card">
            <h2>Импорт посещаемости</h2>
            <p class="muted">Используйте после того, как Python запишет CSV.</p>
            <a class="btn" href="/attendance">Открыть посещаемость</a>
        </div>
    </div>

    <div class="card">
        <form action="/face/recognize" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div>
                    <label for="student_id">ID студента (необязательно)</label>
                    <input type="text" name="student_id" id="student_id" maxlength="64" />
                </div>
                <div>
                    <label for="image">Фото</label>
                    <input type="file" name="image" id="image" accept="image/*" required />
                </div>
            </div>
            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-accent">Распознать</button>
                <a class="btn" href="/face/attendance">Получить посещаемость</a>
            </div>
        </form>
    </div>

    @if ($errors->any())
        <div class="card">
            <strong>Ошибки проверки:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!is_null($error))
        <div class="card">
            <strong>Ошибка сервиса:</strong>
            <div>{{ $error }}</div>
        </div>
    @endif

    @if (!is_null($result))
        <div class="card">
            <h2>Результат распознавания</h2>
            <pre>{{ json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    @endif

    @if (!is_null($attendance))
        <div class="card">
            <h2>Посещаемость</h2>
            <pre>{{ json_encode($attendance, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    @endif
@endsection
