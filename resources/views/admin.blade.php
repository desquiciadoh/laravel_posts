@extends('layouts.main')
@section('content')
<style>
    .admin-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 30px;
        color: #fff;
        letter-spacing: 1px;
    }

    .buttons-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        max-width: 800px;
        margin: 0 auto;
    }

    .admin-btn {
        display: block;
        padding: 25px;
        text-align: center;
        border-radius: 10px;
        color: #fff;
        font-weight: bold;
        font-size: 18px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
    }

    .admin-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.7);
    }

    .admin-btn.create {
        background-color: #3a6a3a;
    }

    .admin-btn.create:hover {
        background-color: #2a5a2a;
    }

    .admin-btn.read {
        background-color: #3a5a6a;
    }

    .admin-btn.read:hover {
        background-color: #2a4a5a;
    }

    .admin-btn.update {
        background-color: #6a5a2a;
    }

    .admin-btn.update:hover {
        background-color: #5a4a25;
    }

    .admin-btn.delete {
        background-color: #6a2a2a;
    }

    .admin-btn.delete:hover {
        background-color: #5a2525;
    }

    .admin-btn.restore {
        background-color: #5a3a6a;
    }

    .admin-btn.restore:hover {
        background-color: #4a305a;
    }

    .admin-btn.back {
        background-color: #444;
    }

    .admin-btn.back:hover {
        background-color: #3a3a3a;
    }
</style>

<main>
    <div class="admin-title">Управление постами</div>

    <div class="buttons-grid">
    <a href="{{ route('post.create') }}" class="admin-btn create">
        Создать
    </a>
    <a href="{{ route('post.find') }}" class="admin-btn read">
        Найти
    </a>
    <a href="{{ route('post.edit') }}" class="admin-btn update">
        Изменить
    </a>
    <a href="{{ route('post.delete') }}" class="admin-btn delete">
        Удалить
    </a>
    <a href="{{ route('post.restore.page') }}" class="admin-btn restore">
        Восстановить
    </a>
    <a href="{{ route('post.index') }}" class="admin-btn back">
        Назад
    </a>
</div>
</main>
@endsection
