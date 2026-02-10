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
      <div class="post-container">
        <div class="post-image" style="background-image: url('{{ $post->imgURL }}')"></div>
        <div class="post-content">
          <div class="post-title">{{ $post->title }}</div>
          <div class="post-message">{{ $post->message }}</div>

          <div class="post-meta">
            <div class="post-author">
              <span class="meta-label">Автор:</span>
              <span class="meta-value">{{ $post->author }}</span>
            </div>
            <div class="post-date">
              <span class="meta-label">Дата публикации:</span>
              <span class="meta-value">{{ $post->created_at->format('d.m.Y') }}</span>
            </div>
          </div>

          @if($post->created_at != $post->updated_at)
            <div class="post-updated">
              <span class="updated-label">Обновлено:</span>
              <span class="updated-date">{{ $post->updated_at->format('d.m.Y H:i') }}</span>
            </div>
          @endif
        </div>
      </div>
    </main>

  </body>
</html>
