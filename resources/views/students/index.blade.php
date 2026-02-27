<!DOCTYPE html>
<html>
    <title>Students List</title>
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
        form, .actions {
            margin-bottom: 20px;
        }
        form > * {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <main>
    <h1>Students</h1>
    
    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif

    <a href="{{ route('students.create') }}">Add New Student</a>
    " "
    <a href="{{ route('students.showDeleted') }}">Restore Deleted Students</a>
    " "
    <a href="{{route('students.admis')}}">Students Admis</a>

    <table border="1">
        <tr>
            <th><a href="{{ route('students.index', ['sort' => 'id']) }}">ID</a></th>
            
            <th><a href="{{ route('students.index', ['sort' => 'classe_id']) }}">Classe</a></th>
            <th>Matière</a></th>
            <th><a href="{{ route('students.index', ['sort' => 'nom']) }}">Nom</a></th>
            <th><a href="{{ route('students.index', ['sort' => 'prenom']) }}">Prenom</a></th>
            <th><a href="{{ route('students.index', ['sort' => 'email']) }}">Email</a></th>
            <th><a href="{{ route('students.index', ['sort' => 'age']) }}">Age</a></th>
            <th>Action</th>
        </tr>
        @foreach ($etudiants as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->classe->nom }}</td>
            <td>
                @foreach ($student->matieres as $matiere)
                    {{ $matiere->nom }} ({{ $matiere->coefficient }}) : {{ $matiere->pivot->note }} 
                    <br>
                @endforeach
                <br> Moyenne : {{ round($student->moyenne(),2) }}
            </td>
            <td>{{ $student->nom }}</td>
            <td>{{ $student->prenom }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>
                <a href="{{ route('students.show', $student->id) }}">Show</a>
                <a href="{{ route('students.edit', $student->id) }}">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>



    <form action="{{ route('students.index') }}" method="GET">
        <input type="text" name="search" placeholder="Search by name" value="{{ request('search') }}">
        <select name="class_id" id="">
            <option value="">Tous les classes</option>
            @foreach ($classes as $classe)
                <option value="{{ $classe->id }}" {{ request('class_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }} ({{ $classe->students_count }} etudiant(s)) </option>
            @endforeach
        </select>   
        <button type="submit">Search</button>
    </form>




    
    </main>
</body>
</html>
