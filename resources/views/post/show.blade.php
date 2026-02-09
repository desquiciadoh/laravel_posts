<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>{{ $post->title }} — PLposts</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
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
      <div class="post-container">
        <div class="post-image" style="background-image: url('{{ $post->imgURL }}')"></div>
        <div class="post-content">
          <div class="post-title">{{ $post->title }}</div>
          <div class="post-message">{{ $post->message }}</div>
        </div>
      </div>
    </main>
    
  </body>
</html>
