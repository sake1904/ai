<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SmartStudent AI' }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap');

        :root {
            --ink: #1b1930;
            --muted: #5a5f7a;
            --paper: #f7f4ef;
            --accent: #ff6b3d;
            --accent-2: #00b8a9;
            --accent-3: #ffd166;
            --card: #ffffff;
            --line: #e9e2d8;
            --shadow: 0 18px 40px rgba(27, 25, 48, 0.14);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Bricolage Grotesque', sans-serif;
            margin: 0;
            color: var(--ink);
            background: radial-gradient(circle at top, #fff4de 0%, #f7f4ef 45%, #e8f7f5 100%);
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: linear-gradient(120deg, rgba(255, 107, 61, 0.18), transparent 40%),
                radial-gradient(circle at 80% 10%, rgba(0, 184, 169, 0.18), transparent 50%),
                radial-gradient(circle at 20% 80%, rgba(255, 209, 102, 0.2), transparent 55%);
            z-index: -1;
        }

        header {
            padding: 28px 24px 16px;
        }

        .shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 16px 48px;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-title span {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .brand-chip {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #fff;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: var(--ink);
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        nav a:hover {
            background: #fff;
        }

        main {
            padding-top: 20px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            animation: float-in 0.5s ease both;
        }

        .card.slim { padding: 16px; }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid var(--line);
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d9d3c7;
            border-radius: 10px;
            background: #fff;
            font-family: inherit;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid var(--ink);
            border-radius: 999px;
            text-decoration: none;
            color: var(--ink);
            background: #fff;
            font-weight: 600;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #fff;
            border-color: transparent;
        }

        .btn-ghost {
            border-color: transparent;
            background: rgba(255, 255, 255, 0.6);
        }

        .muted { color: var(--muted); }

        .pill {
            background: rgba(27, 25, 48, 0.08);
            color: var(--ink);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
        }

        .chart {
            display: grid;
            gap: 10px;
        }

        .bar-row {
            display: grid;
            grid-template-columns: 90px 1fr 40px;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .bar-track {
            position: relative;
            height: 12px;
            background: rgba(27, 25, 48, 0.08);
            border-radius: 999px;
            overflow: hidden;
        }

        .bar-fill {
            position: absolute;
            inset: 0;
            width: 0;
            background: linear-gradient(90deg, var(--accent), var(--accent-3));
            border-radius: 999px;
        }

        @keyframes float-in {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            header { padding: 20px 16px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="shell">
            <div class="brand">
                <div class="brand-title">
                    <div class="brand-chip">SmartStudent</div>
                    <span>Консоль посвящения AI</span>
                </div>
                <nav>
                    <a href="/dashboard">Дашборд</a>
                    <a href="/initiation">Посвящение</a>
                    <a href="/analytics">Аналитика</a>
                    <a href="/students">Студенты</a>
                    <a href="/groups">Группы</a>
                    <a href="/attendance">Посещаемость</a>
                    <a href="/face">Распознавание</a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="/admin/users">Пользователи</a>
                        @endif
                        <form method="post" action="/logout" style="display: inline;">
                            @csrf
                            <button class="btn btn-ghost" type="submit">Выйти</button>
                        </form>
                    @endauth
                    @guest
                        <a href="/login">Войти</a>
                        <a href="/register">Регистрация</a>
                    @endguest
                </nav>
            </div>
        </div>
    </header>
    <main class="shell">
        @yield('content')
    </main>
</body>
</html>
