<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
    <th>Имя</th>
    <th>Фамилия</th>
    <th>статус</th>
</tr>
    @foreach($users as $user)
        <tr>
            <td> {{ $user['name'] }} </td>
            <td> {{ $user['surname'] }} </td>
            <td> {{ $user['banned'] ? 'забанен' : 'активен' }} </td>
        </tr>
        @endforeach
</table>
</body>
</html>