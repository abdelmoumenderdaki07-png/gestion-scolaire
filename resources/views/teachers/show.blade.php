<x-app-layout>
    <x-slot name="header">Fiche enseignant</x-slot>

    <style>
        .info-box { background: white; border: 1px solid #ddd; padding: 16px; max-width: 520px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #eee; font-size: 0.88em; text-align: left; }
        th { width: 130px; background: #f5f5f5; font-weight: bold; color: #444; }
        .btns { margin-top: 14px; display: flex; gap: 8px; }
        .btn { padding: 6px 14px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.87em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
    </style>

    <div class="info-box">
        <table>
            <tr><th>ID</th><td>{{ $teacher->id }}</td></tr>
            <tr><th>Nom</th><td>{{ $teacher->nom }}</td></tr>
            <tr><th>Email</th><td>{{ $teacher->email }}</td></tr>
            <tr><th>Spécialité</th><td>{{ $teacher->specialite }}</td></tr>
            <tr>
                <th>Matières</th>
                <td>
                    @foreach($teacher->matieres as $m)
                        {{ $m->nom }} (coef. {{ $m->coefficient }})<br>
                    @endforeach
                </td>
            </tr>
        </table>
        <div class="btns">
            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-green">Modifier</a>
            <a href="{{ route('teachers.index') }}" class="btn btn-gray">Retour</a>
        </div>
    </div>
</x-app-layout>
