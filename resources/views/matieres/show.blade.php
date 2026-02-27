<!DOCTYPE html>
<html>
<head>
    <title>Matiere Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        main {
            width: 100%;
            max-width: 800px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <main>
    <h1>Matiere Details</h1>

    <table border="1">
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>ID</td>
            <td>{{ $matiere->id }}</td>
        </tr>
        <tr>
            <td>Nom</td>
            <td>{{ $matiere->nom }}</td>
        </tr>
        <tr>
            <td>Coefficient</td>
            <td>{{ $matiere->coefficient }}</td>
        </tr>
        <tr>
            <td>Teachers assignés</td>
            <td>
                @foreach ($matiere->teachers as $teacher)
                    {{ $teacher->nom }} ({{ $teacher->specialite }})<br>
                @endforeach
            </td>
        </tr>
    </table>

    <br>
    <a href="{{ route('matieres.edit', $matiere->id) }}">Edit</a>
    <a href="{{ route('matieres.index') }}">Back</a>
    </main>
</body>
</html>
