<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Create Post — PLposts</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  </head>
  <body>
    <style>
    html, body {
      background-color: #222;
      margin: 0;
      padding: 0;
      font-family: 'Roboto', Arial, sans-serif;
      color: #fff;
    }

    header {
      background-color: #333;
      padding: 15px 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .site {
      font-size: 24px;
      font-weight: bold;
      color: #fff;
      text-decoration: none;
      letter-spacing: 1px;
    }

    .site:hover {
      opacity: 0.9;
    }

    .nav {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav a {
      color: #ccc;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 15px;
      border-radius: 6px;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .nav a:hover {
      color: #fff;
      background-color: #2a2a2a;
    }

    .nav .active {
      color: #fff;
      background-color: #444;
    }

    .alert {
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 500;
      text-align: center;
    }

    .alert-success {
      background-color: #2a4a2a;
      color: #88ff88;
      border: 1px solid #3a6a3a;
    }

    .alert-info {
      background-color: #2a3a4a;
      color: #88aaff;
      border: 1px solid #3a5a6a;
    }

    .alert-error {
      background-color: #4a2a2a;
      color: #ff8888;
      border: 1px solid #6a3a3a;
    }

      main
      {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 60px);
        padding: 20px;
      }

      main form
      {
        background: linear-gradient(145deg, #2a2a2a, #1e1e1e);
        border-radius: 16px;
        padding: 40px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5),
                    inset 0 1px 3px rgba(255, 255, 255, 0.1);
        border: 1px solid #444;
      }

      main form .form-group
      {
        display: flex;
        flex-direction: column;
        gap: 24px;
      }

      main form label
      {
        font-size: 14px;
        font-weight: 500;
        color: #aaa;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
      }

      main form .form-control
      {
        background: #2d2d2d;
        border: 1px solid #444;
        border-radius: 8px;
        padding: 14px 16px;
        font-family: 'Roboto', Arial, sans-serif;
        font-size: 16px;
        color: #fff;
        transition: all 0.3s ease;
        outline: none;
      }

      main form .form-control:focus
      {
        border-color: #64b5f6;
        box-shadow: 0 0 0 3px rgba(100, 181, 246, 0.2);
      }

      main form .form-control::placeholder
      {
        color: #666;
      }

      main form .button
      {
        background: linear-gradient(135deg, #64b5f6, #1976d2);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 14px 28px;
        font-family: 'Roboto', Arial, sans-serif;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 16px;
        width: 100%;
        box-shadow: 0 4px 15px rgba(100, 181, 246, 0.4);
      }

      main form .button:hover
      {
        background: linear-gradient(135deg, #4da6ff, #0d47a1);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(100, 181, 246, 0.6);
      }

      main form .button:active
      {
        transform: translateY(0);
      }

      main form .button:focus
      {
        outline: none;
        box-shadow: 0 0 0 3px rgba(100, 181, 246, 0.3);
      }
    </style>

    <header>
      <a href="/" class="site">PLposts</a>
      <div class="nav">
        <a href="{{ route('post.index') }}">Статьи</a>

        @auth
          <a href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            {{ Auth::user()->name }} (Выйти)
          </a>

          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        @else
          <a href="{{ route('login') }}">Войти</a>
        @endauth
      </div>
    </header>

    <main>
      <form action="{{ route('post.store') }}" method="post">
        @csrf
        <div class="form-group">
          <label for="title">Название</label>
          <input name="title" type="text" class="form-control" id="title" placeholder="Enter post title">
          <label for="title">Текст</label>
          <input name="message" type="text" class="form-control" id="message" placeholder="Enter post message">
          <label for="title">Ссылка на изображение</label>
          <input name="imgURL" type="text" class="form-control" id="imgURL" placeholder="Enter image URL">
        </div>
        <button type="submit" class="button">Создать</button>
      </form>
    </main>

  </body>
</html>
