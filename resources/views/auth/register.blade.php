@extends('layouts.app')

@section('title', 'Регистрация — PLposts')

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
        justify-content: center;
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

    .login-link {
        background-color: #444;
        color: #fff;
        padding: 8px 15px;
        border-radius: 6px;
        font-weight: 500;
    }

    .login-link:hover {
        background-color: #555;
        color: #fff;
    }
</style>

<div class="auth-container">
    <div class="auth-title">Регистрация</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Имя</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

            @error('name')
                <span class="alert alert-error" style="margin-top: 10px; display: block;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autocomplete="email">

            @error('email')
                <span class="alert alert-error" style="margin-top: 10px; display: block;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Пароль</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                   name="password" required autocomplete="new-password">

            @error('password')
                <span class="alert alert-error" style="margin-top: 10px; display: block;">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password-confirm" class="form-label">Подтвердите пароль</label>
            <input id="password-confirm" type="password" class="form-control"
                   name="password_confirmation" required autocomplete="new-password">
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </div>

        <div class="auth-links">
            <a href="{{ route('login') }}" class="login-link">
                Уже есть аккаунт? Войти
            </a>
        </div>
    </form>
</div>
@endsection
