<x-app-layout>
    <x-slot name="header">Fiche étudiant</x-slot>

    <style>
        .info-box { background: white; border: 1px solid #ddd; padding: 16px; max-width: 580px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #eee; font-size: 0.88em; text-align: left; }
        th { width: 140px; background: #f5f5f5; font-weight: bold; color: #444; }
        .btns { margin-top: 14px; display: flex; gap: 8px; }
        .btn { padding: 6px 14px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.87em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
    </style>

    <div class="info-box">
        <table>
            <tr><th>ID</th><td>{{ $student->id }}</td></tr>
            <tr><th>Classe</th><td>{{ $student->classe->nom }}</td></tr>
            <tr><th>Nom</th><td>{{ $student->nom }}</td></tr>
            <tr><th>Prénom</th><td>{{ $student->prenom }}</td></tr>
            <tr><th>Email</th><td>{{ $student->email }}</td></tr>
            <tr><th>Âge</th><td>{{ $student->age }}</td></tr>
            <tr>
                <th>Matières / Notes</th>
                <td>
                    @foreach($student->matieres as $m)
                        {{ $m->nom }} (coef. {{ $m->coefficient }}) : {{ $m->pivot->note ?? '—' }}<br>
                    @endforeach
                    <strong>Moyenne : {{ round($student->moyenne(), 2) }}/20</strong>
                </td>
            </tr>
        </table>
        <div class="btns">
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-green">Modifier</a>
            <a href="{{ route('students.releve', $student->id) }}" class="btn btn-gray">Relevé de notes</a>
            <a href="{{ route('students.index') }}" class="btn btn-gray">Retour</a>
        </div>
    </div>
</x-app-layout>
