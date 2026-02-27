<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Scolaire</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
            padding: 2rem;
        }
        .logo {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        h1 {
            font-size: 2em;
            color: #333;
            margin-bottom: 0.5rem;
        }
        p {
            color: #888;
            font-size: 1em;
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 10px 28px;
            border-radius: 6px;
            font-size: 0.95em;
            font-weight: 600;
            text-decoration: none;
            margin: 6px;
            transition: opacity 0.15s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-primary { background: #4f7dde; color: white; }
        .btn-secondary { background: white; color: #4f7dde; border: 1px solid #4f7dde; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🎓</div>
        <h1>Gestion Scolaire</h1>
        <p>Plateforme de gestion des étudiants, enseignants et matières.</p>

        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Accéder au Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">S'inscrire</a>
        @endauth
    </div>
</body>
</html>
