<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - ERP Back-Office</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 2rem; border-radius: 8px; width: 100%; max-width: 380px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        label { display: block; margin-top: 1rem; font-weight: 600; font-size: .9rem; }
        input[type="email"], input[type="password"] { width: 100%; padding: .6rem; margin-top: .3rem; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; margin-top: 1.5rem; padding: .7rem; background: #1d4ed8; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .error { color: #b91c1c; font-size: .85rem; margin-top: .5rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Masuk ke Sistem</h2>
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label style="font-weight: normal;">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
