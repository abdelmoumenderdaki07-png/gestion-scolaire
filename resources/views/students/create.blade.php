<x-app-layout>
    <x-slot name="header">Ajouter un étudiant</x-slot>

<style>
    body {
        background: #f4f6fb;
        font-family: 'Segoe UI', sans-serif;
    }

    .form-box {
        background: #ffffff;
        padding: 25px;
        max-width: 700px;
        margin: 20px auto;
        border-radius: 12px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.06);
    }

    label {
        display: block;
        font-size: 0.9em;
        margin: 12px 0 5px;
        font-weight: 600;
        color: #333;
    }

    input,
    select {
        width: 100%;
        padding: 9px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.9em;
        transition: 0.2s ease;
    }

    input:focus,
    select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }

    input[type=checkbox] {
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .err-box {
        background: #fee2e2;
        border-left: 4px solid #dc2626;
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 0.85em;
    }

    .section {
        font-weight: 600;
        font-size: 0.95em;
        margin: 22px 0 10px;
        padding-top: 10px;
        border-top: 1px solid #e5e7eb;
        color: #2563eb;
    }

    .subject-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9em;
    }

    .subject-row span {
        flex: 1;
    }

    .subject-row input[type=number] {
        width: 120px;
    }

    .btns {
        margin-top: 20px;
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 8px 18px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9em;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .btn-green {
        background: #2563eb;
        color: white;
    }

    .btn-green:hover {
        background: #1e40af;
        transform: translateY(-2px);
    }

    .btn-gray {
        background: #64748b;
        color: white;
    }

    .btn-gray:hover {
        background: #475569;
    }
</style>

    <div class="form-box">
        @if($errors->any())
            <div class="err-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required>
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" required>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            <label>Âge</label>
            <input type="number" name="age" value="{{ old('age') }}" required>
            <label>Classe</label>
            <select name="classe_id">
                @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->nom }}</option>@endforeach
            </select>

            <div class="section">Matières & Notes</div>
            @foreach($matieres as $m)
                <div class="subject-row">
                    <input type="checkbox" name="matieres[]" value="{{ $m->id }}">
                    <span>{{ $m->nom }} (coef. {{ $m->coefficient }})</span>
                    <input type="number" step="0.01" name="notes[{{ $m->id }}]" placeholder="Note /20" min="0" max="20">
                </div>
            @endforeach

            <div class="btns">
                <button type="submit" class="btn btn-green">Enregistrer</button>
                <a href="{{ route('students.index') }}" class="btn btn-gray">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
