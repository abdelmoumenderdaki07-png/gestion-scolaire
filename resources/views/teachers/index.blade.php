<x-app-layout>
    <x-slot name="header">Liste des enseignants</x-slot>

    <style>
        .bar { margin-bottom: 12px; }
        .btn { padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.85em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
        .btn-red { background: #c62828; color: white; }
        .btn-sm { padding: 4px 8px; font-size: 0.8em; }
        .msg { background: #e8f5e9; border: 1px solid #a5d6a7; padding: 8px 12px; border-radius: 3px; margin-bottom: 12px; font-size: 0.87em; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #ddd; }
        th { background: #e8f5e9; padding: 8px 10px; text-align: left; font-size: 0.83em; border-bottom: 1px solid #ddd; }
        td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 0.86em; }
        tr:last-child td { border-bottom: none; }
    </style>

    @if($message = Session::get('success'))
        <div class="msg">{{ $message }}</div>
    @endif

    <div class="bar">
        <a href="{{ route('teachers.create') }}" class="btn btn-green">+ Ajouter</a>
    </div>

    <table>
        <thead>
            <tr><th>#</th><th>Nom</th><th>Email</th><th>Spécialité</th><th>Matières</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($teachers as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->nom }}</td>
                <td>{{ $t->email }}</td>
                <td>{{ $t->specialite }}</td>
                <td style="font-size:0.83em;">
                    @foreach($t->matieres as $m)
                        {{ $m->nom }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('teachers.show', $t->id) }}" class="btn btn-gray btn-sm">Voir</a>
                    <a href="{{ route('teachers.edit', $t->id) }}" class="btn btn-green btn-sm">Éditer</a>
                    <form action="{{ route('teachers.destroy', $t->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm" onclick="return confirm('Supprimer ?')">Suppr.</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
