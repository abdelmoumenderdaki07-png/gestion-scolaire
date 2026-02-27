<!DOCTYPE html>
<html>
<head>
    <title>Create Matiere</title>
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
    <h1>Create New Matiere</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matieres.store') }}" method="POST">
        @csrf

        <label>Nom:</label>
        <input type="text" name="nom" value="{{ old('nom') }}" required>
        <br>

        <label>Coefficient:</label>
        <input type="number" step="0.1" name="coefficient" value="{{ old('coefficient') }}" required>
        <br>

        <label>Teachers assignés:</label>
        <br>
        @foreach($teachers as $teacher)
            <div>
                <input type="checkbox" name="teachers[]" value="{{ $teacher->id }}">
                <label>{{ $teacher->nom }} ({{ $teacher->specialite }})</label>
            </div>
        @endforeach     
        <br>

        <button type="submit">Create</button>
        <a href="{{ route('matieres.index') }}">Back</a>
    </form>
    </main>
</body>
</html>
