<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Matières') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        .action-bar { margin-bottom: 1.2rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
        .btn { padding: 6px 14px; border-radius: 5px; text-decoration: none; font-size: 0.9em; border: none; cursor: pointer; }
        .btn-primary { background: #4f7dde; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-sm { padding: 3px 9px; font-size: 0.82em; }
        .success-msg { background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 5px; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 0.85em; color: #555; }
        td { padding: 10px 12px; border-top: 1px solid #f0f0f0; font-size: 0.9em; }
        tr:hover td { background: #fafafa; }
    </style>

    <div class="py-8">
        <div class="content-wrap">

            @if ($message = Session::get('success'))
                <div class="success-msg">{{ $message }}</div>
            @endif

            <div class="action-bar">
                <a href="{{ route('matieres.create') }}" class="btn btn-primary">+ Add New Matière</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Coefficient</th>
                        <th>Nb Étudiants</th>
                        <th>Teachers</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($matieres as $matiere)
                    <tr>
                        <td>{{ $matiere->id }}</td>
                        <td>{{ $matiere->nom }}</td>
                        <td>{{ $matiere->coefficient }}</td>
                        <td>{{ $matiere->students_count }}</td>
                        <td>
                            @foreach ($matiere->teachers as $teacher)
                                {{ $teacher->nom }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('matieres.show', $matiere->id) }}" class="btn btn-secondary btn-sm">Show</a>
                            <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this matière?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
