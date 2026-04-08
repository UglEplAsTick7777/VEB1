<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Все публикации</h1>
<a href="{{ route('posts.create') }}">Создать новую статью</a>
<ul>
@foreach($posts as $post)
    <li>
        <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
        [<a href="{{ route('posts.edit', $post->id) }}">Редактировать</a>]
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" onclick="return confirm('Удалить этот пост?')">Удалить</button>
        </form>
    </li>
@endforeach
</ul>
</body>
</html>