<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EduTrack</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        margin: 0;
        background: #f0f4ff;
        color: #222;
    }

    .topbar {
        background: #2563eb; /* أزرق أساسي */
        color: white;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .topbar strong {
        font-size: 1.05em;
        margin-right: 15px;
    }

    .topbar a {
        color: white;
        text-decoration: none;
        margin-left: 14px;
        font-size: 0.9em;
        padding: 4px 8px;
        border-radius: 4px;
        transition: 0.2s ease;
    }

    .topbar a:hover {
        background: rgba(255,255,255,0.2);
    }

    .page-title {
        background: white;
        border-bottom: 2px solid #2563eb;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 1em;
    }

    .main {
        padding: 20px;
        max-width: 1000px;
        margin: 20px auto;
    }

    form.logout {
        display: inline;
        margin: 0;
    }

    form.logout button {
        background: #1e40af;
        border: none;
        padding: 5px 12px;
        border-radius: 4px;
        color: white;
        cursor: pointer;
        font-size: 0.85em;
        transition: 0.2s ease;
    }

    form.logout button:hover {
        background: #1d4ed8;
    }
</style>
</head>
<body>
    <div class="topbar">
        <div>
            <strong>EduTrack</strong>
            <a href="{{ route('dashboard') }}">Accueil</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('students.index') }}">student</a>
                <a href="{{ route('teachers.index') }}">Enseignants</a>
                <a href="{{ route('matieres.index') }}">modules</a>
                <a href="{{ route('classement') }}">Classement</a>
            @endif
            @if(auth()->user()->isStudent())
                <a href="{{ route('students.releve', auth()->user()->student_id) }}">Mon Relevé</a>
            @endif
        </div>
        <div>
            <a href="{{ route('profile.edit') }}">{{ Auth::user()->name }}</a>
            <form class="logout" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        </div>
    </div>

    @isset($header)
        <div class="page-title">{{ $header }}</div>
    @endisset

    <div class="main">
        {{ $slot }}
    </div>
</body>
</html>
