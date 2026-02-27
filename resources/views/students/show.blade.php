<!DOCTYPE html>
<html>
    <title>Student Details</title>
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
    <h1>Student Details</h1>

    <table border="1">
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>ID</td>
            <td>{{ $student->id }}</td>
        </tr>
        <tr>
            <td>classe</td>
            <td>{{ $student->classe->nom }}</td>
        </tr>
        <tr>
            <td>matieres</td>
            <td>
                @foreach ($student->matieres as $matiere)
                    {{ $matiere->nom }} ({{ $matiere->coefficient }}) : {{ $matiere->pivot->note }} 
                    <br>
                @endforeach
                <br> Moyenne : {{ round($student->moyenne(),2) }}

            </td>
        <tr>
            <td>Nom</td>
            <td>{{ $student->nom }}</td>
        </tr>
        <tr>
            <td>Prenom</td>
            <td>{{ $student->prenom }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>{{ $student->email }}</td>
        </tr>
        <tr>
            <td>Age</td>
            <td>{{ $student->age }}</td>
        </tr>
    </table>

    <br>
    <a href="{{ route('students.edit', $student->id) }}">Edit</a>
    <a href="{{ route('students.index') }}">Back</a>
    </main>
</body>
</html>
