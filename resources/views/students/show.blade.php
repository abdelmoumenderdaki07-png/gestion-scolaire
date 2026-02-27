<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>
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
                    {{ $matiere->nom }} ({{ $matiere->coefficient }}) @if (!$loop->last), @endif
                @endforeach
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
</body>
</html>
