<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ручная регистрация</title>
</head>
<body style="font-family: sans-serif; max-width: 400px; margin: 50px auto;">
    <h2>Регистрация автора</h2>

    <form method="POST" action="{{ route('manual.register') }}">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Имя:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 6px;">
            @error('name')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 6px;">
            @error('email')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Пароль (минимум 8 символов):</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 6px;">
            @error('password')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Подтверждение пароля:</label><br>
            <input type="password" name="password_confirmation" required style="width: 100%; padding: 6px;">
        </div>

        <button type="submit" style="padding: 8px 16px;">Зарегистрироваться</button>
    </form>

    <p><a href="{{ route('manual.login') }}">Уже есть аккаунт? Войти</a></p>
</body>
</html>
