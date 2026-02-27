<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Details') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 750px; margin: 0 auto; }
        .detail-card { background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #f0f0f0; font-size: 0.9em; text-align: left; }
        th { width: 160px; color: #666; font-weight: 600; background: #f9fafb; }
        .btn { padding: 7px 16px; border-radius: 5px; text-decoration: none; font-size: 0.9em; border: none; cursor: pointer; }
        .btn-primary { background: #4f7dde; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>

    <div class="py-8">
        <div class="content-wrap">
            <div class="detail-card">
                <table>
                    <tr><th>ID</th><td>{{ $student->id }}</td></tr>
                    <tr><th>Classe</th><td>{{ $student->classe->nom }}</td></tr>
                    <tr><th>Nom</th><td>{{ $student->nom }}</td></tr>
                    <tr><th>Prénom</th><td>{{ $student->prenom }}</td></tr>
                    <tr><th>Email</th><td>{{ $student->email }}</td></tr>
                    <tr><th>Age</th><td>{{ $student->age }}</td></tr>
                    <tr>
                        <th>Matières</th>
                        <td>
                            @foreach ($student->matieres as $matiere)
                                {{ $matiere->nom }} (coef. {{ $matiere->coefficient }}) : {{ $matiere->pivot->note }}<br>
                            @endforeach
                            <strong>Moyenne : {{ round($student->moyenne(), 2) }}</strong>
                        </td>
                    </tr>
                </table>

                <div style="margin-top: 1.5rem; display:flex; gap:10px;">
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('students.releve', $student->id) }}" class="btn btn-secondary">📄 Relevé de notes</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
