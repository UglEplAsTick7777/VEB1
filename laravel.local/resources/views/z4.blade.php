<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <select>
            @foreach ($data as $item)
        <option value="{{ $item }}">{{ $item }}</option>
            @endforeach
    </select>
        <br>
    @foreach ($massiv as $item)
    <input type="text" value="{{ $item }}">
    @endforeach
</br>
<ul>
@foreach ($days as $day)
        <li class="{{ $day == $currentDay ? 'active' : ''}}">{{ $day }}
                        @if($day == 8)
                - сегодня такое число
            @endif
        </li>
        
    @endforeach
</ul>
</body>
</html>