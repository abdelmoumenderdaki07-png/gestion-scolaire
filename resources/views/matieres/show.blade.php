<x-app-layout>
    <x-slot name="header">Détails matière</x-slot>

    <style>
        .info-box { background: white; border: 1px solid #ddd; padding: 16px; max-width: 460px; border-radius: 4px; }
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
            <tr><th>ID</th><td>{{ $matiere->id }}</td></tr>
            <tr><th>Nom</th><td>{{ $matiere->nom }}</td></tr>
            <tr><th>Coefficient</th><td>{{ $matiere->coefficient }}</td></tr>
            <tr>
                <th>Enseignants</th>
                <td>
                    @foreach($matiere->teachers as $t)
                        {{ $t->nom }} ({{ $t->specialite }})<br>
                    @endforeach
                </td>
            </tr>
        </table>
        <div class="btns">
            <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-green">Modifier</a>
            <a href="{{ route('matieres.index') }}" class="btn btn-gray">Retour</a>
        </div>
    </div>
</x-app-layout>
