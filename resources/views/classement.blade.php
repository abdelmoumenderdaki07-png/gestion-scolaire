<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Classement des Étudiants') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 0.85em; color: #555; }
        td { padding: 10px 12px; border-top: 1px solid #f0f0f0; font-size: 0.9em; vertical-align: top; }
        tr:hover td { background: #fafafa; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.78em; font-weight: bold; color: white; }
        .badge-major { background: goldenrod; color: #333; }
        .badge-admis { background: #28a745; }
        .badge-ajourne { background: #dc3545; }
        .success-msg { background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 5px; margin-bottom: 1rem; }
    </style>

    <div class="py-8">
        <div class="content-wrap">

            @if ($message = Session::get('success'))
                <div class="success-msg">{{ $message }}</div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Classe</th>
                        <th>Matière / Moyenne</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $i => $student)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $student->classe->nom }}</td>
                        <td>
                            @foreach ($student->matieres as $matiere)
                                {{ $matiere->nom }} ({{ $matiere->coefficient }}) : {{ $matiere->pivot->note }}<br>
                            @endforeach
                            <strong>Moyenne : {{ round($student->moyenne(), 2) }}</strong><br>
                            <span class="badge badge-{{ strtolower($student->badge == 'Major' ? 'major' : ($student->badge == 'Admis' ? 'admis' : 'ajourne')) }}">
                                {{ $student->badge }}
                            </span>
                        </td>
                        <td>{{ $student->nom }}</td>
                        <td>{{ $student->prenom }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('students.show', $student->id) }}" style="color:#4f7dde; font-size:0.87em;">Show</a>
                            <a href="{{ route('students.edit', $student->id) }}" style="color:#4f7dde; font-size:0.87em; margin-left:6px;">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
