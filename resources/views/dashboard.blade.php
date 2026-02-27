<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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
            max-width: 1000px;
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

    <h1>Dashboard</h1>

    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif

    <a href="{{ route('students.index') }}">Go to Students List</a>
    &nbsp;&nbsp;
    <a href="{{ route('teachers.index') }}">Go to Teachers List</a>
    &nbsp;&nbsp;
    <a href="{{ route('matieres.index') }}">Go to Matieres List</a>

    <br><br>

    <table border="1">
        <tr>
            <th>Entity</th>
            <th>Total Count</th>
        </tr>

        <tr>
            <td>Students</td>
            <td>{{ $students }}</td>
        </tr>

        <tr>
            <td>Classes</td>
            <td>{{ $classes }}</td>
        </tr>

        <tr>
            <td>Teachers</td>
            <td>{{ $teachers }}</td>
        </tr>

        <tr>
            <td>Matieres</td>
            <td>{{ $matieres }}</td>
        </tr>

    </table>
    <p>Moyenne générale des élèves: {{ round($moyenne_generale,2) }}</p>
    <p>Classe avec la meilleur moyenne : {{ $bestClasse->nom }}</p>

    </main>
</body>
</html>