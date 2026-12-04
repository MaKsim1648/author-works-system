<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ручной вход</title>
</head>
<body style="font-family: sans-serif; max-width: 400px; margin: 50px auto;">
    <h2>Вход в систему</h2>

    <form method="POST" action="{{ route('manual.login') }}">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 6px;">
            @error('email')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Пароль:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 6px;">
        </div>

        <div style="margin-bottom: 12px;">
            <label>
                <input type="checkbox" name="remember"> Запомнить меня
            </label>
        </div>

        <button type="submit" style="padding: 8px 16px;">Войти</button>
    </form>

    <p><a href="{{ route('manual.register') }}">Нет аккаунта? Зарегистрироваться</a></p>
</body>
</html>
