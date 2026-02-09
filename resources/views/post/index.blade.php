<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>Все посты — PLposts</title>
    <link rel="stylesheet" href="/css/posts.css">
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
        background-color: #222;
        padding: 30px 5%;
      }

      .page-title {
        text-align: center;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 30px;
        color: #fff;
      }

      .posts-container {
        width: 60%;
        max-width: 1200px;
        margin: 0 auto;
        background-color: #333;
        padding: 20px;
        border-radius: 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
      }

      .post-link {
        width: 32%;
        text-decoration: none;
        color: inherit;
        display: block;
      }

      .post {
        background-color: #444;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        transition: transform 0.2s;
        cursor: pointer;
      }

      .post:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.7);
      }

      .post-image {
        height: 200px;
        background-size: cover;
        background-position: center;
      }

      .post-title {
        padding: 12px 15px;
        color: white;
        font-weight: bold;
        font-size: 16px;
        text-align: center;
        background-color: #555;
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
      <div class="page-title">Все статьи</div>
      <div class="posts-container">
      @foreach($posts as $post)
        <a href="{{ route('post.show', $post->id ) }}" class="post-link">
          <div class="post">
            <div class="post-image" style="background-image: url('{{ $post->imgURL }}')"></div>
            <div class="post-title">{{ $post->title }}</div>
          </div>
        </a>
      @endforeach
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
