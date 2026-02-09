@extends('layouts.main')
@section('content')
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
    <script src="{{ asset('js/admin.js') }}"></script>
@endsection
