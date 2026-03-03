<x-app-layout>
    <x-slot name="header">Classement des étudiants</x-slot>

    <style>
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #ddd; }
        th { background: #e8f5e9; padding: 8px 10px; text-align: left; font-size: 0.83em; border-bottom: 1px solid #ddd; }
        td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 0.86em; vertical-align: top; }
        tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 3px; font-size: 0.78em; font-weight: bold; }
        .badge-major { background: #fff9c4; color: #5d4037; }
        .badge-ok { background: #e8f5e9; color: #2c6e49; }
        .badge-fail { background: #ffebee; color: #c62828; }
        a.link { color: #2c6e49; font-size: 0.85em; }
        .msg { background: #e8f5e9; border: 1px solid #a5d6a7; padding: 8px 12px; border-radius: 3px; margin-bottom: 12px; font-size: 0.87em; }
    </style>

    @if($message = Session::get('success'))
        <div class="msg">{{ $message }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Rang</th>
                <th>Classe</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Matières / Moyenne</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->classe->nom }}</td>
                <td>{{ $s->nom }}</td>
                <td>{{ $s->prenom }}</td>
                <td style="font-size:0.83em;">
                    @foreach($s->matieres as $m)
                        {{ $m->nom }}: {{ $m->pivot->note ?? '—' }}<br>
                    @endforeach
                    <strong>{{ round($s->moyenne(), 2) }}/20</strong>
                </td>
                <td>
                    @php $badge = $s->badge ?? ''; @endphp
                    @if($badge === 'Major')
                        <span class="badge badge-major">Major</span>
                    @elseif($badge === 'Admis')
                        <span class="badge badge-ok">Admis</span>
                    @else
                        <span class="badge badge-fail">Ajourné</span>
                    @endif
                </td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('students.show', $s->id) }}" class="link">Voir</a> |
                    <a href="{{ route('students.edit', $s->id) }}" class="link">Éditer</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
