<!DOCTYPE html>
<html>
<head>
    <title>Edit Matiere</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        main {
            width: 100%;
            max-width: 600px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input, select, button {
            margin-bottom: 10px;
            padding: 8px;
        }
    </style>
</head>
<body>
    <main>
    <h1>Edit Matiere</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom', $matiere->nom) }}" required>
        <br>

        <label>Coefficient:</label>
        <input type="number" step="0.1" name="coefficient" value="{{ old('coefficient', $matiere->coefficient) }}" required>
        <br>

        <label>Teachers assignés:</label>
        <br>
        @foreach($teachers as $teacher)
            @php
                $hasTeacher = $matiere->teachers->contains($teacher->id);
            @endphp
            <div>
                <input type="checkbox" name="teachers[]" value="{{ $teacher->id }}" {{ $hasTeacher ? 'checked' : '' }}>
                <label>{{ $teacher->nom }} ({{ $teacher->specialite }})</label>
            </div>
        @endforeach
        <br>

        <button type="submit">Update</button>
        <a href="{{ route('matieres.index') }}">Back</a>
    </form>
    </main>
</body>
</html>
