<x-app-layout>
    <x-slot name="header">Étudiants archivés</x-slot>

    <style>
        .msg { background: #e8f5e9; border: 1px solid #a5d6a7; padding: 8px 12px; border-radius: 3px; margin-bottom: 12px; font-size: 0.87em; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #ddd; }
        th { background: #f5f5f5; padding: 8px 10px; text-align: left; font-size: 0.83em; border-bottom: 1px solid #ddd; }
        td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 0.86em; }
        tr:last-child td { border-bottom: none; }
        .btn { padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.83em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
        .top { margin-bottom: 10px; }
    </style>

    @if($message = Session::get('success'))
        <div class="msg">{{ $message }}</div>
    @endif

    <div class="top">
        <a href="{{ route('students.index') }}" class="btn btn-gray">← Retour</a>
    </div>

    <table>
        <thead>
            <tr><th>#</th><th>Classe</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Âge</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($etudiants as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->classe->nom }}</td>
                <td>{{ $s->nom }}</td>
                <td>{{ $s->prenom }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->age }}</td>
                <td><a href="{{ route('students.restore', $s->id) }}" class="btn btn-green">Restaurer</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
