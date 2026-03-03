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
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(-45deg, #1f4037, #99f2c8, #4f7dde, #6a11cb);
        background-size: 400% 400%;
        animation: gradientMove 12s ease infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container {
        text-align: center;
        padding: 3rem 2.5rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        color: white;
        max-width: 500px;
        width: 90%;
    }

    .logo {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    h1 {
        font-size: 2.2em;
        margin-bottom: 0.6rem;
        font-weight: 700;
    }

    p {
        font-size: 1em;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .btn {
        display: inline-block;
        padding: 12px 32px;
        border-radius: 30px;
        font-size: 0.95em;
        font-weight: 600;
        text-decoration: none;
        margin: 6px;
        transition: 0.3s ease;
    }

    .btn-primary {
        background: white;
        color: #2c6e49;
    }

    .btn-primary:hover {
        background: #e6f4ea;
        transform: translateY(-3px);
    }

    .btn-secondary {
        background: transparent;
        border: 2px solid white;
        color: white;
    }

    .btn-secondary:hover {
        background: rgba(255,255,255,0.2);
        transform: translateY(-3px);
    }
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
        @endauth
    </div>
</body>
</html>
