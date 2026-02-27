<!DOCTYPE html>
<html>
<head>
    <title>Teachers List</title>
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
    <h1>Teachers</h1>
    
    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif

    <a href="{{ route('teachers.create') }}">Add New Teacher</a>
    &nbsp;&nbsp;
    <a href="{{ route('students.index') }}">Go to Students List</a>
    <br><br>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Spécialité</th>
            <th>Matières</th>
            <th>Action</th>
        </tr>
        @foreach ($teachers as $teacher)
        <tr>
            <td>{{ $teacher->id }}</td>
            <td>{{ $teacher->nom }}</td>
            <td>{{ $teacher->email }}</td>
            <td>{{ $teacher->specialite }}</td>
            <td>
                @foreach ($teacher->matieres as $matiere)
                    {{ $matiere->nom }}@if (!$loop->last), @endif
                @endforeach
            </td>
            <td>
                <a href="{{ route('teachers.show', $teacher->id) }}">Show</a>
                <a href="{{ route('teachers.edit', $teacher->id) }}">Edit</a>
                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline;">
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
