<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Редактировать статью</h1>
<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    <label>Заголовок</label><br>
    <input type="text" name="title" value="{{ $post->title }}" required><br><br>
    <label>Контент</label><br>
    <textarea name="content" rows="5" required>{{ $post->content }}</textarea><br><br>
    <button type="submit">Обновить</button>
</form>
<a href="{{ route('posts.show', $post->id) }}">Назад</a>
</body>
</html>