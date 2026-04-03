<?php

use Illuminate\Support\Facades\Route;
//1
    Route::get('/test', function () {
    return 'картофель';
});
//2
    Route::get('/direct/test', function () {
    return 'томаты';
});

//3
    Route::get('/user/{name}', function ($name) {
    return 'яблоко '. $name;
});
//7
    Route::get('/user/{id}/{name}', function ($id , $name) {
    return 'морковь';
})->where([
    'id' => '[0-9]+',                     
    'name' => '[a-z]{3,}', 
    
]);
//4
    Route::get('/user/{surname}/{name}/', function ($surname, $name) {
    return 'фамилия ' . $surname . ' имя '. $name;
});
//9
    Route::get('/city/{name}', function ($name) {
    return 'сухофрукты';
})->whereAlpha('name');
//5 маршруты перекрываются с 9 задачей. Ничего не поделать тут
    Route::get('/city/{city?}', function ($city = 'novosibirsk') {
    return 'сити '. $city;
});

//8
    Route::get('/posts/{date}', function ($date) {
    return 'некий огурец';
})->where([
    'date' => '^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$'
]);
