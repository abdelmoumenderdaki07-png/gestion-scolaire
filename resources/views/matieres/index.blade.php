<x-app-layout>
    <x-slot name="header">Liste des matières</x-slot>

    <style>
    body {
        background: #f4f6fb;
        font-family: 'Segoe UI', sans-serif;
    }

    .bar {
        margin-bottom: 15px;
    }

    .btn {
        padding: 7px 14px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.85em;
        text-decoration: none;
        transition: 0.2s ease;
        display: inline-block;
    }

    .btn-green {
        background: #2563eb;
        color: white;
    }

    .btn-green:hover {
        background: #1e40af;
        transform: translateY(-2px);
    }

    .btn-gray {
        background: #64748b;
        color: white;
    }

    .btn-gray:hover {
        background: #475569;
    }

    .btn-red {
        background: #dc2626;
        color: white;
    }

    .btn-red:hover {
        background: #991b1b;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 0.8em;
    }

    .msg {
        background: #e0f2fe;
        border-left: 4px solid #2563eb;
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 0.9em;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    }

    th {
        background: #2563eb;
        color: white;
        padding: 10px;
        text-align: left;
        font-size: 0.85em;
    }

    td {
        padding: 9px 10px;
        border-bottom: 1px solid #eee;
        font-size: 0.88em;
    }

    tr:hover {
        background: #f1f5ff;
    }

    tr:last-child td {
        border-bottom: none;
    }
</style>

    @if($message = Session::get('success'))
        <div class="msg">{{ $message }}</div>
    @endif

    <div class="bar">
        <a href="{{ route('matieres.create') }}" class="btn btn-green">+ Ajouter</a>
    </div>

    <table>
        <thead>
            <tr><th>#</th><th>Nom</th><th>Coefficient</th><th>Nb étudiants</th><th>Enseignants</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($matieres as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->nom }}</td>
                <td>{{ $m->coefficient }}</td>
                <td>{{ $m->students_count }}</td>
                <td style="font-size:0.83em;">
                    @foreach($m->teachers as $t)
                        {{ $t->nom }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('matieres.show', $m->id) }}" class="btn btn-gray btn-sm">Voir</a>
                    <a href="{{ route('matieres.edit', $m->id) }}" class="btn btn-green btn-sm">Éditer</a>
                    <form action="{{ route('matieres.destroy', $m->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red btn-sm" onclick="return confirm('Supprimer ?')">Suppr.</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
