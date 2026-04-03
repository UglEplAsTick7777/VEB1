<!DOCTYPE html>
<html>
<head>
    <title>Список товаров</title>
</head>
<body>
    <h1>Товары</h1>
    <ul>
        @foreach($products as $product)
            <li>
                <a href="/products/{{ $product->id }}">{{ $product->name }}</a> - {{ $product->price }} ₽
            </li>
        @endforeach
    </ul>
</body>
</html>