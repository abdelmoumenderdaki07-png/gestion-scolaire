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
    </style>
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
    <main>
    <h1>Students</h1>
    
    @if ($message = Session::get('success'))
        <div>
            {{ $message }}
        </div>
    @endif



    <table border="1">
        <tr>
            <th><a href="{{ route('students.index', ['sort' => 'id']) }}">ID</a></th>
            
            <th><a href="{{ route('students.index', ['sort' => 'classe_id']) }}">Classe</a></th>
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
            <td>{{ $student->nom }}</td>
            <td>{{ $student->prenom }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>
                <a href="{{ route('students.restore', $student->id) }}">Restore</a>
            </td>
        </tr>
        @endforeach
    </table>



    </main>
</body>
</html>
