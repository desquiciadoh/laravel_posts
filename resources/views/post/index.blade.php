<head>
  <meta charset="utf-8">
  <title>Все посты — PLposts</title>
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
      <a href="/" class="site">PLposts</a>
      <div class="nav">

        @auth
          <a href="{{ route('post.admin') }}">Управление постами</a>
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
