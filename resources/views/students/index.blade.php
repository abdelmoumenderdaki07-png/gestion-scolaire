<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <style>
        .pagination {
            font-size: 10px !important;
            gap: 2px !important;
        }
        .pagination a, 
        .pagination span, 
        .pagination button,
        .pagination .page-link, 
        .pagination .page-item span {
            padding: 2px 4px !important;
            font-size: 10px !important;
            line-height: 1 !important;
            height: auto !important;
            min-height: 20px !important;
        }
        .pagination li {
            margin: 0 !important;
        }
    </style>
</head>
<body>
    <h1>Students</h1>
    
    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif

    <a href="{{ route('students.create') }}">Add New Student</a>
    <a href="{{ route('students.showDeleted') }}">Restore Deleted Students</a>

    <table border="1">
        <tr>
            <th><a href="{{ route('students.index', ['sort' => 'id']) }}">ID</a></th>
            
            <th><a href="{{ route('students.index', ['sort' => 'classe_id']) }}">Classe</a></th>
            <th><a href="{{ route('students.index', ['sort' => 'matiere_id']) }}">Matière</a></th>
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
                    {{ $matiere->nom }} ({{ $matiere->coefficient }}) @if (!$loop->last), @endif
                @endforeach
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
                <option value="{{ $classe->id }}" {{ request('class_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>




    {{-- {{ $etudiants->links() }} --}}
</body>
</html>
