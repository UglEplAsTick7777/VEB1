<!DOCTYPE html>
<html>
<head>
    <title>{{ $product->name }}</title>
</head>
<body>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <p>Цена: {{ $product->price }} ₽</p>
    <a href="/">Вернуться к списку товаров</a>
</body>
</html>