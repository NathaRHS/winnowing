<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Plateforme anti-plagiat')</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-alt: #eef3f9;
            --text: #17324d;
            --muted: #5d7186;
            --border: #d6e0ea;
            --primary: #0f6cbd;
            --primary-soft: #dbeafe;
            --success: #1f7a4f;
            --warning: #b26b00;
            --danger: #b42318;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(180deg, #f8fbff 0%, #eef4fa 100%);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }
        .shell {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: #102a43;
            color: #f0f4f8;
            padding: 24px 18px;
        }
        .brand {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #bcccdc;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .nav-group {
            margin-bottom: 24px;
        }
        .nav-label {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9fb3c8;
            margin-bottom: 10px;
        }
        .nav-link {
            display: block;
            padding: 10px 12px;
            border-radius: 10px;
            color: #e6edf3;
            margin-bottom: 6px;
        }
        .nav-link.active,
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.10);
        }
        .content {
            padding: 28px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 16px;
        }
        .page-title {
            margin: 0;
            font-size: 30px;
        }
        .page-note {
            margin: 6px 0 0;
            color: var(--muted);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }
        .grid {
            display: grid;
            gap: 18px;
        }
        .grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }
        .card h2, .card h3 {
            margin-top: 0;
        }
        .stat-number {
            font-size: 34px;
            font-weight: 700;
            margin: 8px 0 0;
        }
        .muted {
            color: var(--muted);
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }
        th {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn, button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        .btn-secondary {
            background: var(--surface-alt);
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-disabled {
            background: #dfe7ef;
            color: #7b8794;
            cursor: not-allowed;
        }
        .stack > * + * {
            margin-top: 14px;
        }
        .list {
            margin: 0;
            padding-left: 18px;
        }
        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--muted);
            font-size: 14px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .form-group.full {
            grid-column: 1 / -1;
        }
        input, textarea, select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 12px;
            font: inherit;
            background: #fff;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        .empty {
            padding: 18px;
            border-radius: 14px;
            background: var(--surface-alt);
            color: var(--muted);
        }
        .code-box {
            background: #0b1f33;
            color: #d9e2ec;
            border-radius: 14px;
            padding: 16px;
            white-space: pre-wrap;
            font-family: Consolas, monospace;
            font-size: 13px;
            min-height: 220px;
        }
        .status {
            display: inline-block;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 700;
            background: var(--surface-alt);
        }
        .status.success { color: var(--success); }
        .status.warning { color: var(--warning); }
        .status.danger { color: var(--danger); }
        @media (max-width: 1024px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { padding-bottom: 10px; }
            .content { padding: 18px; }
            .grid.cols-2, .grid.cols-3, .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">Winowwing</div>
            <div class="subtitle">Plateforme Laravel de gestion des examens et de pré-analyse de plagiat.</div>

            <div class="nav-group">
                <span class="nav-label">Général</span>
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Espace étudiant</span>
                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">Tableau de bord</a>
                <a class="nav-link {{ request()->routeIs('student.exams.*') ? 'active' : '' }}" href="{{ route('student.exams.index') }}">Examens</a>
                <a class="nav-link {{ request()->routeIs('student.submissions.*') ? 'active' : '' }}" href="{{ route('student.submissions.index') }}">Soumissions</a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Espace professeur</span>
                <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">Tableau de bord</a>
                <a class="nav-link {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}" href="{{ route('teacher.exams.index') }}">Examens</a>
                <a class="nav-link {{ request()->routeIs('teacher.submissions.*') ? 'active' : '' }}" href="{{ route('teacher.exams.index') }}">Soumissions</a>
                <a class="nav-link {{ request()->routeIs('teacher.reports.*') ? 'active' : '' }}" href="{{ route('teacher.exams.index') }}">Rapports</a>
            </div>
        </aside>

        <main class="content">
            <div class="topbar">
                <div>
                    <h1 class="page-title">@yield('page_title', 'Plateforme anti-plagiat')</h1>
                    <p class="page-note">@yield('page_note', 'Structure des pages Laravel avant intégration complète de la logique métier.')</p>
                </div>
                <div class="badge">Version UI sans auth</div>
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>
