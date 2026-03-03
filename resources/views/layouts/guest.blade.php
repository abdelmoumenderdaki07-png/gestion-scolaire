<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Suivi Scolaire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .box { background: white; border: 1px solid #ccc; padding: 30px; width: 340px; border-radius: 4px; }
        .box h2 { margin: 0 0 20px; font-size: 1.1em; text-align: center; color: #2c6e49; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Suivi Scolaire</h2>
        {{ $slot }}
    </div>
</body>
</html>
