<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Deleted Students') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        .success-msg { background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 5px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 0.85em; color: #555; }
        td { padding: 10px 12px; border-top: 1px solid #f0f0f0; font-size: 0.9em; }
        tr:hover td { background: #fafafa; }
        .btn { padding: 4px 11px; border-radius: 5px; text-decoration: none; font-size: 0.85em; border: none; cursor: pointer; }
        .btn-success { background: #28a745; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>

    <div class="py-8">
        <div class="content-wrap">

            @if ($message = Session::get('success'))
                <div class="success-msg">{{ $message }}</div>
            @endif

            <div style="margin-bottom:1rem;">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">← Back to Students</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Classe</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->classe->nom }}</td>
                        <td>{{ $student->nom }}</td>
                        <td>{{ $student->prenom }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td>
                            <a href="{{ route('students.restore', $student->id) }}" class="btn btn-success">Restore</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
