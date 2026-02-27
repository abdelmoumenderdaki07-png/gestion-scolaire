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
            <th><a href=>ID</a></th>
            
            <th><a href=>Classe</a></th>
            <th>Matière</a></th>
            <th><a href=>Nom</a></th>
            <th><a href=>Prenom</a></th>
            <th><a href=>Email</a></th>
            <th><a href=>Age</a></th>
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
                <br>
                <span style="
                    padding:2px 5px;
                    color:white;
                    border-radius:4px;
                    font-size:0.85em;
                    background-color:
                        @if($student->badge == 'Major') gold
                        @elseif($student->badge == 'Admis') green
                        @else red
                        @endif;
                    ">
                    {{ $student->badge }}
                </span>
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





    
    </main>
</body>
</html>
