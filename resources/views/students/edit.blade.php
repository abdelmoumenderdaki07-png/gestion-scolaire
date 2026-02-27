<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Student') }}
        </h2>
    </x-slot>

    <style>
        .content-wrap { padding: 2rem; max-width: 680px; margin: 0 auto; }
        .form-card { background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-size: 0.9em; color: #555; margin-bottom: 4px; font-weight: 600; }
        .form-group input, .form-group select { width: 100%; padding: 8px 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.9em; box-sizing: border-box; }
        .error-box { background: #f8d7da; color: #721c24; padding: 10px 16px; border-radius: 5px; margin-bottom: 1rem; }
        .error-box ul { margin: 0; padding-left: 18px; }
        .btn { padding: 8px 18px; border-radius: 5px; text-decoration: none; font-size: 0.9em; border: none; cursor: pointer; }
        .btn-primary { background: #4f7dde; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .matiere-row { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .matiere-row input[type=number] { width: 140px; }
        .section-label { font-weight: 600; font-size: 0.9em; color: #555; margin-bottom: 8px; display: block; }
    </style>

    <div class="py-8">
        <div class="content-wrap">
            <div class="form-card">

                @if ($errors->any())
                    <div class="error-box">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="nom" value="{{ old('nom', $student->nom) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom :</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $student->prenom) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Age :</label>
                        <input type="number" name="age" value="{{ old('age', $student->age) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Classe :</label>
                        <select name="classe_id">
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ $student->classe_id == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <span class="section-label">Matières &amp; Notes :</span>
                    @foreach($matieres as $matiere)
                        @php
                            $hasMatiere = $student->matieres->contains($matiere->id);
                            $noteValue = $hasMatiere ? $student->matieres->find($matiere->id)->pivot->note : '';
                        @endphp
                        <div class="matiere-row">
                            <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}" {{ $hasMatiere ? 'checked' : '' }}>
                            <label>{{ $matiere->nom }} (coef. {{ $matiere->coefficient }})</label>
                            <input type="number" step="0.01" name="notes[{{ $matiere->id }}]" value="{{ $noteValue }}" placeholder="Note /20" min="0" max="20">
                        </div>
                    @endforeach

                    <div style="margin-top: 1.5rem; display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
