<!DOCTYPE html>
<html>
<head>
    <title>Teacher Details</title>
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
    <h1>Teacher Details</h1>

    <table border="1">
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>ID</td>
            <td>{{ $teacher->id }}</td>
        </tr>
        <tr>
            <td>Nom</td>
            <td>{{ $teacher->nom }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>{{ $teacher->email }}</td>
        </tr>
        <tr>
            <td>Spécialité</td>
            <td>{{ $teacher->specialite }}</td>
        </tr>
        <tr>
            <td>Matières assignées</td>
            <td>
                @foreach ($teacher->matieres as $matiere)
                    {{ $matiere->nom }} ({{ $matiere->coefficient }})<br>
                @endforeach
            </td>
        </tr>
    </table>

    <br>
    <a href="{{ route('teachers.edit', $teacher->id) }}">Edit</a>
    <a href="{{ route('teachers.index') }}">Back</a>
    </main>
</body>
</html>
