<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  </head>
  <body>

    <header>
      <div class="site">PLposts</div>
      <div class="nav">
        <div onclick="window.location.href='/posts'">Статьи</div>
        <div onclick="window.location.href='/posts/admin'">Написать статью</div>
      </div>
    </header>
    @yield('content')
  </body>
</html>
