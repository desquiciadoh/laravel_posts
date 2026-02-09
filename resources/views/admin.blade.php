<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Админка — PLposts</title>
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
      }

      .site {
        font-size: 24px;
        font-weight: bold;
      }

      .nav {
        display: flex;
        gap: 20px;
      }

      .nav div {
        cursor: pointer;
        opacity: 0.9;
      }

      .nav div:hover {
        opacity: 1;
      }

      main {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 60px);
        padding: 20px;
        background-color: #222;
      }

      .admin-title {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 40px;
        text-align: center;
        background: linear-gradient(135deg, #64b5f6, #1976d2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 2px 10px rgba(100, 181, 246, 0.3);
      }

      .buttons-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        max-width: 700px;
        width: 100%;
      }

      .admin-btn {
        background: linear-gradient(145deg, #2a2a2a, #1e1e1e);
        border: none;
        border-radius: 12px;
        padding: 25px 20px;
        font-family: 'Roboto', Arial, sans-serif;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4),
                    inset 0 1px 3px rgba(255, 255, 255, 0.1);
        border: 1px solid #444;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
      }

      .admin-btn i {
        font-size: 28px;
        margin-bottom: 8px;
      }

      .admin-btn.create {
        background: linear-gradient(135deg, #4caf50, #2e7d32);
        border-color: #4caf50;
      }

      .admin-btn.read {
        background: linear-gradient(135deg, #2196f3, #0d47a1);
        border-color: #2196f3;
      }

      .admin-btn.update {
        background: linear-gradient(135deg, #ff9800, #e65100);
        border-color: #ff9800;
      }

      .admin-btn.delete {
        background: linear-gradient(135deg, #f44336, #c62828);
        border-color: #f44336;
      }

      .admin-btn.restore {
        background: linear-gradient(135deg, #9c27b0, #4a148c);
        border-color: #9c27b0;
      }

      .admin-btn.back {
        background: linear-gradient(135deg, #607d8b, #37474f);
        border-color: #607d8b;
      }

      .admin-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6),
                    inset 0 1px 3px rgba(255, 255, 255, 0.2);
      }

      .admin-btn:active {
        transform: translateY(0);
      }

      .admin-btn.create:hover {
        box-shadow: 0 10px 30px rgba(76, 175, 80, 0.5);
      }

      .admin-btn.read:hover {
        box-shadow: 0 10px 30px rgba(33, 150, 243, 0.5);
      }

      .admin-btn.update:hover {
        box-shadow: 0 10px 30px rgba(255, 152, 0, 0.5);
      }

      .admin-btn.delete:hover {
        box-shadow: 0 10px 30px rgba(244, 67, 54, 0.5);
      }

      .admin-btn.restore:hover {
        box-shadow: 0 10px 30px rgba(156, 39, 176, 0.5);
      }

      .admin-btn.back:hover {
        box-shadow: 0 10px 30px rgba(96, 125, 139, 0.5);
      }

      .admin-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
      }

      @media (max-width: 500px) {
        .buttons-grid {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>

    <header>
      <div class="site">PLposts</div>
      <div class="nav">
        <div onclick="window.location.href='/posts'">Статьи</div>
        <div onclick="window.location.href='/posts/admin'">Написать статью</div>
      </div>
    </header>

    <main>
      <div class="admin-title">Управление постами</div>

      <div class="buttons-grid">
        <a href="/posts/create" class="admin-btn create">
          Создать
        </a>
        <a href="/posts/find" class="admin-btn read">
          Найти
        </a>
        <a href="/posts/edit" class="admin-btn update">
          Изменить
        </a>
        <a href="/posts/delete" class="admin-btn delete">
          Удалить
        </a>
        <a href="/posts/restore" class="admin-btn restore">
          Восстановить
        </a>
        <a href="/posts" class="admin-btn back">
          Назад
        </a>
      </div>
    </main>
    <script>
      @if(session('success'))
        alert('{{ session('success') }}');
      @elseif(session('info'))
        alert('{{ session('info') }}');
      @endif
    </script>
  </body>
</html>
