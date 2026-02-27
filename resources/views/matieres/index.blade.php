<!DOCTYPE html>
<html>
<head>
    <title>Matieres List</title>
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
    <h1>Matieres</h1>
    
    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif

    <a href="{{ route('matieres.create') }}">Add New Matiere</a>
    &nbsp;&nbsp;
    <a href="{{ route('students.index') }}">Go to Students List</a>
    &nbsp;&nbsp;
    <a href="{{ route('teachers.index') }}">Go to Teachers List</a>
    <br><br>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Coefficient</th>
            <th>Students Number</th>
            <th>Teachers</th>
            <th>Action</th>
        </tr>
        @foreach ($matieres as $matiere)
        <tr>
            <td>{{ $matiere->id }}</td>
            <td>{{ $matiere->nom }}</td>
            <td>{{ $matiere->coefficient }}</td>
            <td>{{ $matiere->students_count }}</td>
            <td>
                @foreach ($matiere->teachers as $teacher)
                    {{ $teacher->nom }}@if (!$loop->last), @endif
                @endforeach
            </td>
            <td>
                <a href="{{ route('matieres.show', $matiere->id) }}">Show</a>
                <a href="{{ route('matieres.edit', $matiere->id) }}">Edit</a>
                <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    </main>
</body>
</html>
