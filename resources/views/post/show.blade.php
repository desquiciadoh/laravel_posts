<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <title>{{ $post->title }} — PLposts</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
      html, body
      {
        background-color: #222;
        margin: 0;
        padding: 0;
        font-family: 'Roboto', Arial, sans-serif;
        color: #fff;
      }

      header
      {
        background-color: #333;
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      header .site
      {
        font-size: 24px;
        font-weight: bold;
      }

      header .nav
      {
        display: flex;
        gap: 20px;
      }

      header .nav div
      {
        cursor: pointer;
        opacity: 0.9;
      }

      header.nav div:hover
      {
        opacity: 1;
      }

      main
      {
        background-color: #222;
        padding: 30px 5%;
        display: flex;
        justify-content: center;
      }

      .post-container
      {
        width: 60%;
        max-width: 1000px;
        background-color: #333;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
      }

      .post-image
      {
        height: 400px;
        background-size: cover;
        background-position: center;
      }

      .post-content
      {
        padding: 30px;
      }

      .post-title
      {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #fff;
        text-align: center;
      }

      .post-message
      {
        font-size: 18px;
        line-height: 1.6;
        color: #ccc;
        white-space: pre-wrap;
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
