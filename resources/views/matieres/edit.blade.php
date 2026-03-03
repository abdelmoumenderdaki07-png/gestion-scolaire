<x-app-layout>
    <x-slot name="header">Modifier la matière</x-slot>

    <style>
        .form-box { background: white; border: 1px solid #ddd; padding: 20px; max-width: 460px; border-radius: 4px; }
        label { display: block; font-size: 0.85em; margin: 10px 0 3px; font-weight: bold; }
        input { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 3px; font-size: 0.88em; box-sizing: border-box; }
        input[type=checkbox] { width: 16px; height: 16px; padding: 0; cursor: pointer; flex-shrink: 0; }
        .err-box { background: #ffebee; border: 1px solid #ef9a9a; padding: 8px 12px; border-radius: 3px; margin-bottom: 12px; font-size: 0.85em; }
        .err-box ul { margin: 0; padding-left: 16px; }
        .section { font-weight: bold; font-size: 0.85em; margin: 16px 0 6px; border-top: 1px solid #eee; padding-top: 10px; }
        .check-row { display: flex; gap: 8px; align-items: center; padding: 4px 0; font-size: 0.87em; }
        .btns { margin-top: 16px; display: flex; gap: 8px; }
        .btn { padding: 6px 14px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.88em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
    </style>

    <div class="form-box">
        @if($errors->any())
            <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
            @csrf @method('PUT')
            <label>Nom de la matière</label>
            <input type="text" name="nom" value="{{ old('nom', $matiere->nom) }}" required>
            <label>Coefficient</label>
            <input type="number" step="0.1" name="coefficient" value="{{ old('coefficient', $matiere->coefficient) }}" required>

            <div class="section">Enseignants assignés</div>
            @foreach($teachers as $t)
                <div class="check-row">
                    <input type="checkbox" name="teachers[]" value="{{ $t->id }}" {{ $matiere->teachers->contains($t->id) ? 'checked' : '' }}>
                    <span>{{ $t->nom }} ({{ $t->specialite }})</span>
                </div>
            @endforeach

            <div class="btns">
                <button type="submit" class="btn btn-green">Mettre à jour</button>
                <a href="{{ route('matieres.index') }}" class="btn btn-gray">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
