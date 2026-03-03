<x-app-layout>
    <x-slot name="header">Liste des étudiants</x-slot>

<style>
    body {
        background: #f4f6fb;
        font-family: 'Segoe UI', sans-serif;
    }

    .bar {
        display: flex;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn {
        padding: 6px 14px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85em;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .btn:hover {
        background: #1e40af;
        transform: translateY(-2px);
    }

    .btn-gray {
        background: #64748b;
    }

    .btn-gray:hover {
        background: #475569;
    }

    .btn-red {
        background: #dc2626;
    }

    .btn-red:hover {
        background: #991b1b;
    }

    .msg {
        background: #e0f2fe;
        border-left: 4px solid #2563eb;
        padding: 10px 14px;
        border-radius: 6px;
        margin-bottom: 14px;
        font-size: 0.9em;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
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

    th a {
        color: white;
        text-decoration: none;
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

    input[type=text],
    select {
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 0.85em;
    }

    input:focus,
    select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }

    .pager {
        margin-top: 15px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        font-size: 0.85em;
    }

    .pager a {
        color: #2563eb;
        text-decoration: none;
    }

    .pager .cur {
        font-weight: bold;
        color: #1e40af;
    }
</style>

    @if($message = Session::get('success'))
        <div class="msg">{{ $message }}</div>
    @endif

    <div class="bar">
        <a href="{{ route('students.create') }}" class="btn">+ Ajouter</a>
        <a href="{{ route('students.showDeleted') }}" class="btn btn-gray">Archivés</a>
        <a href="{{ route('students.admis') }}" class="btn btn-gray">Admis</a>
    </div>

    <form style="display:flex; gap:6px; margin-bottom:12px; flex-wrap:wrap;" action="{{ route('students.index') }}" method="GET">
        <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}">
        <select name="class_id">
            <option value="">Toutes les classes</option>
            @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filtrer</button>
    </form>

    <table>
        <thead>
            <tr>
                <th><a href="{{ route('students.index', ['sort'=>'id']) }}">#</a></th>
                <th><a href="{{ route('students.index', ['sort'=>'classe_id']) }}">Classe</a></th>
                <th><a href="{{ route('students.index', ['sort'=>'nom']) }}">Nom</a></th>
                <th><a href="{{ route('students.index', ['sort'=>'prenom']) }}">Prénom</a></th>
                <th><a href="{{ route('students.index', ['sort'=>'email']) }}">Email</a></th>
                <th><a href="{{ route('students.index', ['sort'=>'age']) }}">Âge</a></th>
                <th>Moyenne</th>
                <th>Actions</th>
            </tr>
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
                <td>{{ round($s->moyenne(), 2) }}</td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('students.show', $s->id) }}" class="btn btn-gray">Voir</a>
                    <a href="{{ route('students.edit', $s->id) }}" class="btn">Éditer</a>
                    <form action="{{ route('students.destroy', $s->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red" onclick="return confirm('Supprimer ?')">Suppr.</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($etudiants->hasPages())
        <div class="pager">
            Affichage {{ $etudiants->firstItem() }}–{{ $etudiants->lastItem() }} sur {{ $etudiants->total() }} &nbsp;|&nbsp;
            @if(!$etudiants->onFirstPage()) <a href="{{ $etudiants->previousPageUrl() }}">← Préc.</a> @endif
            @foreach($etudiants->getUrlRange(1,$etudiants->lastPage()) as $page => $url)
                @if($page == $etudiants->currentPage()) <span class="cur">{{ $page }}</span>
                @else <a href="{{ $url }}">{{ $page }}</a> @endif
            @endforeach
            @if($etudiants->hasMorePages()) <a href="{{ $etudiants->nextPageUrl() }}">Suiv. →</a> @endif
        </div>
    @endif
</x-app-layout>
