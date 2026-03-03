<x-app-layout>
    <x-slot name="header">Modifier l'enseignant</x-slot>

    <style>
        .form-box { background: white; border: 1px solid #ddd; padding: 20px; max-width: 520px; border-radius: 4px; }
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

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
            @csrf @method('PUT')
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $teacher->nom) }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $teacher->email) }}" required>
            <label>Spécialité</label>
            <input type="text" name="specialite" value="{{ old('specialite', $teacher->specialite) }}" required>

            <div class="section">Matières assignées</div>
            @foreach($matieres as $m)
                <div class="check-row">
                    <input type="checkbox" name="matieres[]" value="{{ $m->id }}" {{ $teacher->matieres->contains($m->id) ? 'checked' : '' }}>
                    <span>{{ $m->nom }} (coef. {{ $m->coefficient }})</span>
                </div>
            @endforeach

            <div class="btns">
                <button type="submit" class="btn btn-green">Mettre à jour</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-gray">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
