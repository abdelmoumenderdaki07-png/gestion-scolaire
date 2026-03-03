<x-app-layout>
    <x-slot name="header">Modifier l'étudiant</x-slot>

    <style>
        .form-box { background: white; border: 1px solid #ddd; padding: 20px; max-width: 580px; border-radius: 4px; }
        label { display: block; font-size: 0.85em; margin: 10px 0 3px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 3px; font-size: 0.88em; box-sizing: border-box; }
        input[type=checkbox] { width: 16px; height: 16px; padding: 0; cursor: pointer; flex-shrink: 0; }
        .err-box { background: #ffebee; border: 1px solid #ef9a9a; padding: 8px 12px; border-radius: 3px; margin-bottom: 12px; font-size: 0.85em; }
        .err-box ul { margin: 0; padding-left: 16px; }
        .section { font-weight: bold; font-size: 0.85em; margin: 16px 0 6px; border-top: 1px solid #eee; padding-top: 10px; }
        .subject-row { display: flex; align-items: center; gap: 8px; padding: 5px 0; border-bottom: 1px solid #f5f5f5; font-size: 0.87em; }
        .subject-row input[type=number] { width: 100px; }
        .btns { margin-top: 16px; display: flex; gap: 8px; }
        .btn { padding: 6px 14px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.88em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
        .btn:hover { opacity: 0.85; }
    </style>

    <div class="form-box">
        @if($errors->any())
            <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf @method('PUT')
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $student->nom) }}" required>
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom', $student->prenom) }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
            <label>Âge</label>
            <input type="number" name="age" value="{{ old('age', $student->age) }}" required>
            <label>Classe</label>
            <select name="classe_id">
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $student->classe_id == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                @endforeach
            </select>

            <div class="section">Matières & Notes</div>
            @foreach($matieres as $m)
                @php $has = $student->matieres->contains($m->id); $note = $has ? $student->matieres->find($m->id)->pivot->note : ''; @endphp
                <div class="subject-row">
                    <input type="checkbox" name="matieres[]" value="{{ $m->id }}" {{ $has ? 'checked' : '' }}>
                    <span>{{ $m->nom }} (coef. {{ $m->coefficient }})</span>
                    <input type="number" step="0.01" name="notes[{{ $m->id }}]" value="{{ $note }}" placeholder="Note /20" min="0" max="20">
                </div>
            @endforeach

            <div class="btns">
                <button type="submit" class="btn btn-green">Mettre à jour</button>
                <a href="{{ route('students.index') }}" class="btn btn-gray">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
