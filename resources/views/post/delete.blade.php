<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Delete Post — PLposts</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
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

      main {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 60px);
        padding: 20px;
        background: linear-gradient(135deg, #1a1a1a 0%, #222 100%);
      }

      .page-title {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 40px;
        text-align: center;
        background: linear-gradient(135deg, #f44336, #c62828);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 2px 10px rgba(244, 67, 54, 0.3);
      }

      .delete-box {
        background: linear-gradient(145deg, #2a2a2a, #1e1e1e);
        border-radius: 16px;
        padding: 40px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5),
                    inset 0 1px 3px rgba(255, 255, 255, 0.1);
        border: 1px solid #444;
      }

      .delete-box .form-group {
        display: flex;
        flex-direction: column;
        gap: 24px;
      }

      .delete-box label {
        font-size: 16px;
        font-weight: 500;
        color: #aaa;
        margin-bottom: 10px;
        letter-spacing: 0.5px;
      }

      .delete-box .form-control {
        background: #2d2d2d;
        border: 2px solid #f44336;
        border-radius: 10px;
        padding: 16px 20px;
        font-family: 'Roboto', Arial, sans-serif;
        font-size: 18px;
        color: #fff;
        transition: all 0.3s ease;
        outline: none;
        text-align: center;
      }

      .delete-box .form-control:focus {
        border-color: #ff5252;
        box-shadow: 0 0 0 4px rgba(244, 67, 54, 0.2);
      }

      .delete-box .form-control::placeholder {
        color: #777;
      }

      .delete-box .button {
        background: linear-gradient(135deg, #f44336, #c62828);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 16px 32px;
        font-family: 'Roboto', Arial, sans-serif;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 12px;
        width: 100%;
        box-shadow: 0 5px 20px rgba(244, 67, 54, 0.4);
      }

      .delete-box .button:hover {
        background: linear-gradient(135deg, #ff5252, #b71c1c);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(244, 67, 54, 0.6);
      }

      .delete-box .button:active {
        transform: translateY(0);
      }

      .delete-box .button:focus {
        outline: none;
        box-shadow: 0 0 0 4px rgba(244, 67, 54, 0.3);
      }

      .warning-text {
        font-size: 14px;
        color: #ff5252;
        text-align: center;
        margin-top: 10px;
        font-weight: 500;
      }

      .info-text {
        font-size: 13px;
        color: #888;
        text-align: center;
        margin-top: 8px;
      }
    </style>
  </head>
  <body>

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
      <div class="page-title">Удаление поста</div>

      <div class="delete-box">
        <form action="{{ route('post.destroy') }}" method="post">
          @csrf
          @method('delete')

          <div class="form-group">
            <label for="post_id">Введите ID поста</label>
            <input
              type="number"
              class="form-control"
              id="post_id"
              name="id"
              placeholder="Например: 1"
              required
              min="1"
            >

            <button type="submit" class="button">
              Удалить пост
            </button>

            <div class="info-text">
              Введите номер поста, который хотите удалить
            </div>
          </div>
        </form>
      </div>
    </main>

  </body>
</html>
