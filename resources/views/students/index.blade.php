<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Students') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        .action-bar { margin-bottom: 1.2rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
        .btn { padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 0.9em; border: none; cursor: pointer; }
        .btn-primary { background: #4f7dde; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-sm { padding: 3px 9px; font-size: 0.82em; }
        .success-msg { background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 5px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 0.85em; color: #555; }
        td { padding: 10px 12px; border-top: 1px solid #f0f0f0; font-size: 0.9em; vertical-align: top; }
        tr:hover td { background: #fafafa; }
        .search-bar { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 1.2rem; }
        .search-bar input, .search-bar select { padding: 6px 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.9em; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 4px; font-size: 0.78em; font-weight: bold; color: white; }
        .badge-gold { background: goldenrod; }
        .badge-green { background: #28a745; }
        .badge-red { background: #dc3545; }
    </style>

    <div class="py-8">
        <div class="content-wrap">

            @if ($message = Session::get('success'))
                <div class="success-msg">{{ $message }}</div>
            @endif

            <div class="action-bar">
                <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add New Student</a>
                <a href="{{ route('students.showDeleted') }}" class="btn btn-secondary">Restore Deleted</a>
                <a href="{{ route('students.admis') }}" class="btn btn-secondary">Students Admis</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th><a href="{{ route('students.index', ['sort' => 'id']) }}">ID</a></th>
                        <th><a href="{{ route('students.index', ['sort' => 'classe_id']) }}">Classe</a></th>
                        <th>Matière / Moyenne</th>
                        <th><a href="{{ route('students.index', ['sort' => 'nom']) }}">Nom</a></th>
                        <th><a href="{{ route('students.index', ['sort' => 'prenom']) }}">Prénom</a></th>
                        <th><a href="{{ route('students.index', ['sort' => 'email']) }}">Email</a></th>
                        <th><a href="{{ route('students.index', ['sort' => 'age']) }}">Age</a></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->classe->nom }}</td>
                        <td>
                            @foreach ($student->matieres as $matiere)
                                {{ $matiere->nom }} ({{ $matiere->coefficient }}) : {{ $matiere->pivot->note }}<br>
                            @endforeach
                            <strong>Moyenne : {{ round($student->moyenne(), 2) }}</strong>
                        </td>
                        <td>{{ $student->nom }}</td>
                        <td>{{ $student->prenom }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-secondary btn-sm">Show</a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="search-bar">
                <form action="{{ route('students.index') }}" method="GET" style="display:flex; gap:8px; flex-wrap:wrap;">
                    <input type="text" name="search" placeholder="Search by name" value="{{ request('search') }}">
                    <select name="class_id">
                        <option value="">Tous les classes</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('class_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }} ({{ $classe->students_count }} étudiant(s))
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>

            {{-- Pagination --}}
            @if($etudiants->hasPages())
                <div style="margin-top:1.2rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <span style="font-size:0.85em; color:#888;">
                        Affichage {{ $etudiants->firstItem() }}–{{ $etudiants->lastItem() }} sur {{ $etudiants->total() }} étudiant(s)
                    </span>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        {{-- Previous --}}
                        @if($etudiants->onFirstPage())
                            <span style="padding:5px 12px; border-radius:5px; background:#f3f4f6; color:#aaa; font-size:0.87em;">← Précédent</span>
                        @else
                            <a href="{{ $etudiants->previousPageUrl() }}" style="padding:5px 12px; border-radius:5px; background:#4f7dde; color:white; font-size:0.87em; text-decoration:none;">← Précédent</a>
                        @endif

                        {{-- Page numbers --}}
                        @foreach($etudiants->getUrlRange(1, $etudiants->lastPage()) as $page => $url)
                            @if($page == $etudiants->currentPage())
                                <span style="padding:5px 12px; border-radius:5px; background:#4f7dde; color:white; font-size:0.87em; font-weight:700;">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" style="padding:5px 12px; border-radius:5px; background:#f3f4f6; color:#555; font-size:0.87em; text-decoration:none;">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if($etudiants->hasMorePages())
                            <a href="{{ $etudiants->nextPageUrl() }}" style="padding:5px 12px; border-radius:5px; background:#4f7dde; color:white; font-size:0.87em; text-decoration:none;">Suivant →</a>
                        @else
                            <span style="padding:5px 12px; border-radius:5px; background:#f3f4f6; color:#aaa; font-size:0.87em;">Suivant →</span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
