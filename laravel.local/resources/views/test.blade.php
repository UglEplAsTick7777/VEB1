<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <p> первый элемент массива: {{ $arr[0] }}<p>
   <p> второй элемент массива: {{ $arr[1] }}<p>
   <p> сумма: {{ $arr[0] + $arr[1] }} <p>
    <p>{{ count($arr) }}<p>
    <p>{{-- ого --}}<p>
@if ($isAuth)
вы авторизованы
@else
вы не авторизованы
@endif
<p>@if ($num > 0)
больше нуля
@elseif ($num === 0)
ноль
@else
меньше нуля
@endif<p>
    <p>@if (count($arr) >= 1)
в массиве есть записи
@else
в массиве нет записей
@endif
<p>


</body>
</html>