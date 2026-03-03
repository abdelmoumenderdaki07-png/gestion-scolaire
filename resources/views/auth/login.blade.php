<x-guest-layout>
    <style>
        body {
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            font-family: 'Segoe UI', sans-serif;
        }

        form {
            background: #ffffff;
            max-width: 400px;
            margin: 60px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        label {
            display: block;
            font-size: 0.9em;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        input[type=email],
        input[type=password] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
            font-size: 0.95em;
            transition: 0.3s ease;
        }

        input:focus {
            border-color: #2c6e49;
            outline: none;
            box-shadow: 0 0 0 3px rgba(44, 110, 73, 0.2);
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .submit {
            background: #2c6e49;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .submit:hover {
            background: #1b4332;
            transform: translateY(-2px);
        }

        .err {
            color: #d90429;
            font-size: 0.8em;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        a {
            color: #2c6e49;
            font-size: 0.85em;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            text-decoration: underline;
        }

        .status {
            background: #e6f4ea;
            border-left: 4px solid #2c6e49;
            padding: 10px;
            border-radius: 6px;
            font-size: 0.85em;
            margin-bottom: 15px;
        }
    </style>

    @if(session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="err">{{ $message }}</div>@enderror

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
        @error('password')<div class="err">{{ $message }}</div>@enderror

        <div class="row">
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
            <button type="submit" class="submit">Connexion</button>
        </div>
    </form>
</x-guest-layout>
