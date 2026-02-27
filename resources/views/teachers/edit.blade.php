<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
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
    <h1>Edit Teacher</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom', $teacher->nom) }}" required>
        <br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $teacher->email) }}" required>
        <br>

        <label>Spécialité:</label>
        <input type="text" name="specialite" value="{{ old('specialite', $teacher->specialite) }}" required>
        <br>

        <label>Matières assignées:</label>
        <br>
        @foreach($matieres as $matiere)
            @php
                $hasMatiere = $teacher->matieres->contains($matiere->id);
            @endphp
            <div>
                <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}" {{ $hasMatiere ? 'checked' : '' }}>
                <label>{{ $matiere->nom }} ({{ $matiere->coefficient }})</label>
            </div>
        @endforeach
        <br>

        <button type="submit">Update</button>
        <a href="{{ route('teachers.index') }}">Back</a>
    </form>
    </main>
</body>
</html>
