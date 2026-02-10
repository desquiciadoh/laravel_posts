@extends('layouts.app')

@section('title', 'Вход — PLposts')

@section('content')
<style>
    .auth-container {
        max-width: 500px;
        margin: 0 auto;
        background-color: #333;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.7);
    }

    .auth-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 30px;
        color: #fff;
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #aaa;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 15px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        background-color: #222;
        border: 1px solid #444;
        border-radius: 8px;
        color: #fff;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background-color: #1f1f1f;
        border-color: #666;
        box-shadow: 0 0 0 0.25rem rgba(102, 102, 102, 0.3);
        outline: none;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 15px 0;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        background-color: #222;
        border: 1px solid #444;
        accent-color: #666;
    }

    .form-check-label {
        color: #ccc;
        font-size: 14px;
    }

    .btn-group {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .btn-group .btn {
        flex: 1;
    }

    .auth-links {
        display: flex;
        justify-content: space-between;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #444;
    }

    .auth-link {
        color: #666;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .auth-link:hover {
        color: #888;
        text-decoration: underline;
    }

    .register-link {
        background-color: #444;
        color: #fff;
        padding: 8px 15px;
        border-radius: 6px;
        font-weight: 500;
    }

    .register-link:hover {
        background-color: #555;
        color: #fff;
    }
</style>

<div class="auth-container">
    <div class="auth-title">Вход в аккаунт</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

            @error('email')
                <span class="alert alert-error" style="margin-top: 10px; display: block;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Пароль</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                   name="password" required autocomplete="current-password">

            @error('password')
                <span class="alert alert-error" style="margin-top: 10px; display: block;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                Запомнить меня
            </label>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Войти</button>
        </div>

        <div class="auth-links">
            <a href="{{ route('register') }}" class="register-link">
                Зарегистрироваться
            </a>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">
                    Забыли пароль?
                </a>
            @endif
        </div>
    </form>
</div>
@endsection
