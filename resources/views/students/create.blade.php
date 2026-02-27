<!DOCTYPE html>
<html>
    <title>Create Student</title>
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
    <h1>Create New Student</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom') }}" required>
        @error('nom')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Prenom:</label>
        <input type="text" name="prenom" value="{{ old('prenom') }}" required>
        @error('prenom')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <label>Age:</label>
        <input type="number" name="age" value="{{ old('age') }}" required>
        @error('age')
            <span>{{ $message }}</span>
        @enderror
        <br><br>

        <select name="classe_id" id="">
            @foreach($classes as $classe)
            <option value="{{ $classe->id }}">
                {{ $classe->nom }}
            </option>
            @endforeach
        </select>
        <br><br>
        checkbox pour les matieres
        <br>
        @foreach($matieres as $matiere)
            <div>
                <input type="checkbox" name="matieres[]" value="{{ $matiere->id }}">
                <label>{{ $matiere->nom }} ({{ $matiere->coefficient }}) ({{ $matiere->students_count }} etudiant(s)) </label>
                <input type="number" step="0.01" name="notes[{{ $matiere->id }}]" placeholder="Note (ex: 15.5)" min="0" max="20" style="display:inline-block; width:150px; margin-left:10px;">
            </div>
        @endforeach     
        <br><br>

        <button type="submit">Create</button>
        <a href="{{ route('students.index') }}">Back</a>
    </form>
    </main>
</body>
</html>
