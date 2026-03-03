
<x-guest-layout>
    <style>
        label { display: block; font-size: 0.85em; margin-bottom: 3px; }
        input { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 3px; margin-bottom: 12px; box-sizing: border-box; font-size: 0.9em; }
        .submit { background: #2c6e49; color: white; border: none; padding: 7px 18px; border-radius: 3px; cursor: pointer; font-size: 0.9em; }
        .submit:hover { background: #1f5235; }
        .err { color: red; font-size: 0.8em; margin-top: -10px; margin-bottom: 8px; }
        .bottom { text-align: right; }
        a { color: #2c6e49; font-size: 0.82em; }
    </style>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nom complet</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        @error('name')<div class="err">{{ $message }}</div>@enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email')<div class="err">{{ $message }}</div>@enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
        @error('password')<div class="err">{{ $message }}</div>@enderror

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>
        @error('password_confirmation')<div class="err">{{ $message }}</div>@enderror

        <div class="bottom">
            <a href="{{ route('login') }}">Déjà inscrit ?</a> &nbsp;
            <button type="submit" class="submit">Créer le compte</button>
        </div>
    </form>
</x-guest-layout>