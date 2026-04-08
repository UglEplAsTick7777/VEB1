<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Создать новую статью</h1>
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <label>Заголовок</label><br>
    <input type="text" name="title" required><br><br>
    <label>Контент</label><br>
    <textarea name="content" rows="5" required></textarea><br><br>
    <button type="submit">Создать</button>
</form>
 @foreach($links as $link)
<a href="{{ $link['href'] }}">Назад</a>
@endforeach
</body>
</html>