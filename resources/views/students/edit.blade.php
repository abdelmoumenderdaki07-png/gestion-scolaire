<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    @if ($errors->any())
        <div>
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

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom', $student->nom) }}" required>
        @error('nom')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Prenom:</label>
        <input type="text" name="prenom" value="{{ old('prenom', $student->prenom) }}" required>
        @error('prenom')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        @error('email')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Age:</label>
        <input type="number" name="age" value="{{ old('age', $student->age) }}" required>
        @error('age')
            <span>{{ $message }}</span>
        @enderror
        <br><br>
        <select name="classe_id" id="">
            @foreach($classes as $classe)
            <option value="{{ $classe->id }}" {{ $student->classe_id == $classe->id ? 'selected' : '' }}>
                {{ $classe->nom }}
            </option>
            @endforeach
        </select>
        <br><br>
        checkbox pour les matieres
        <br>
        @foreach($matieres as $matiere)
            <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}" {{ in_array($matiere->id, $student->matieres->pluck('id')->toArray()) ? 'checked' : '' }}>
            {{ $matiere->nom }} ({{ $matiere->coefficient }})
            <br>
        @endforeach
        <br><br>

        <button type="submit">Update</button>
        <a href="{{ route('students.index') }}">Back</a>
    </form>
</body>
</html>
